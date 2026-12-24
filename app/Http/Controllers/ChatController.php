<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\ChatSetting;
use App\Models\WorkNote;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;










use Illuminate\Http\RedirectResponse;
use Carbon\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Cache;

class ChatController extends Controller
{
    /**
     * Display the main chat view or PIN lock/setup screen.
     */
    /**
     * Display the main chat view or PIN lock/setup screen.
     */

    /** Auto-lock after 10 minutes of inactivity; returns true if unlocked. */
    private function chatUnlocked(): bool
    {
        if (!session('chat_unlocked')) return false;
        $last = (int) session('chat_last_activity', 0);
        if ($last && now()->timestamp - $last > 600) {
            session()->forget(['chat_unlocked','chat_last_activity']);
            return false;
        }
        session(['chat_last_activity' => now()->timestamp]);
        return true;
    }
    private function markUnlocked(): void { session(['chat_unlocked'=>true,'chat_last_activity'=>now()->timestamp]); }

    /** Chat data is only served to the Chat Support UI itself (AJAX), never to a direct browser navigation. */
    private function isChatUiRequest(Request $request): bool
    {
        return $request->ajax() && $request->header('X-Requested-With') === 'XMLHttpRequest';
    }

    /** Opportunistic 24h auto-delete, throttled to once per 5 minutes per dyno. */
    private function maybePruneOldMessages(): void
    {
        try {
            if (Cache::store('file')->add('worknotes_auto_delete_prune', 1, 60)) {
                if (ChatSetting::autoDeleteEnabled()) ChatMessage::pruneOlderThan24Hours();
                if (ChatSetting::autoDeleteSeenEnabled()) ChatMessage::pruneSeenOlderThan1Hour();
            }
        } catch (\Throwable) {
            // Cleanup must never break fetching messages.
        }
    }

    public function index(Request $request): View
    {
        // Whenever a user visits or reloads /chat, always reset the unlocked session
        // so that the lock code is strictly required on every fresh load / refresh.
        session()->forget(['chat_unlocked','chat_last_activity']);

        $isConfigured = ChatSetting::isPinConfigured();
        $isUnlocked = false;
        $names = ChatSetting::getParticipantNames();
        $name1 = $names['name1'];
        $name2 = $names['name2'];

        $state = $isConfigured ? 'locked' : 'setup_pin';

        $autoDelete24h = ChatSetting::autoDeleteEnabled();
        $autoDeleteSeen1h = ChatSetting::autoDeleteSeenEnabled();
        return view('chat.index', compact('state', 'isConfigured', 'isUnlocked', 'name1', 'name2', 'autoDelete24h', 'autoDeleteSeen1h'));
    }

    /**
     * Initial 4-digit PIN setup.
     */
    public function setupPin(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'pin' => ['required', 'digits:4', 'numeric'],
        ]);

        if (ChatSetting::isPinConfigured() && !$this->chatUnlocked()) {
            // Account-based recovery: logged-in user must confirm account password.
            $request->validate(['account_password' => ['required','string']]);
            if (!Hash::check($request->account_password, $request->user()->password)) {
                return response()->json(['status'=>'error','message'=>'Account password incorrect.'], 422);
            }
        }
        ChatSetting::setPin($request->pin);
        $this->markUnlocked();

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'PIN configured successfully!',
                'unlocked' => true,
                'redirect' => route('chat.index'),
            ]);
        }

        return redirect()->route('chat.index')->with('success', 'Security PIN configured successfully!');
    }

    /**
     * Verify the 4-digit PIN to unlock the chat.
     */
    public function verifyPin(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'pin' => ['required', 'digits:4', 'numeric'],
        ]);

        $key = 'chat-pin:' . $request->user()->id . ':' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $secs = RateLimiter::availableIn($key);
            return response()->json(['status'=>'error','message'=>"Too many attempts. Try again in {$secs} seconds."], 429);
        }
        if (ChatSetting::verifyPin($request->pin)) {
            RateLimiter::clear($key);
            $this->markUnlocked();

            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'PIN verified successfully!',
                    'unlocked' => true,
                ]);
            }

            return redirect()->route('chat.index');
        }

        RateLimiter::hit($key, 900);
        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Incorrect PIN code. Please try again.',
            ], 422);
        }

        return back()->withErrors(['pin' => 'Incorrect PIN code. Please try again.']);
    }

    /**
     * Lock the chat session.
     */
    public function lock(Request $request): RedirectResponse|JsonResponse
    {
        session()->forget(['chat_unlocked','chat_last_activity']);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Chat locked.',
                'redirect' => route('chat.index'),
            ]);
        }

        return redirect()->route('chat.index');
    }

    /**
     * Fetch all recent messages or delta messages after a specific ID with presence heartbeat.
     * Highly optimized for cloud MySQL to minimize latency and round-trips.
     */
    public function fetchMessages(Request $request): JsonResponse
    {
        if (!$this->isChatUiRequest($request)) {
            return response()->json(['error' => 'Forbidden.'], 403)->header('Cache-Control', 'no-store, private');
        }
        if (!$this->chatUnlocked()) {
            return response()->json(['error' => 'Unauthorized. Chat is locked.'], 403);
        }
        $this->maybePruneOldMessages();

        $afterId = $request->query('after_id');
        $currentUser = trim($request->query('current_user', ''));
        $isTyping = filter_var($request->query('is_typing', false), FILTER_VALIDATE_BOOLEAN);
        $activeStatus = filter_var($request->query('active_status', true), FILTER_VALIDATE_BOOLEAN);
        $readReceipts = filter_var($request->query('read_receipts', true), FILTER_VALIDATE_BOOLEAN);

        // Identify personas: A (name1) and B (name2) are separate users.
        // Presence is keyed by stable persona slot, not nickname, so renaming
        // a participant never loses their last-seen history.
        $names = ChatSetting::getParticipantNames();
        $isPersona1 = strtolower($currentUser) === strtolower($names['name1']);
        $otherUser = $isPersona1 ? $names['name2'] : $names['name1'];
        $presenceKey = $isPersona1 ? 'presence_persona_1' : 'presence_persona_2';
        $otherKey = $isPersona1 ? 'presence_persona_2' : 'presence_persona_1';
        // Legacy nickname-keyed records, read once as fallback/migration source.
        $legacyKey = 'presence_' . md5(strtolower($currentUser));
        $legacyOtherKey = 'presence_' . md5(strtolower($otherUser));

        // Pre-rename defaults (User 1/User 2) map to persona slots A/B.
        $legacyDefaultKey = 'presence_' . md5($isPersona1 ? 'user 1' : 'user 2');
        $legacyDefaultOtherKey = 'presence_' . md5($isPersona1 ? 'user 2' : 'user 1');
        $settings = ChatSetting::whereIn('key', [$presenceKey, $otherKey, $legacyKey, $legacyOtherKey, $legacyDefaultKey, $legacyDefaultOtherKey, 'chat_theme', 'auto_delete_24h'])
            ->get()
            ->keyBy('key');

        // High-performance throttled presence update for current user
        if (!empty($currentUser)) {
            $nowTs = now()->timestamp;
            $shouldUpdate = false;
            $currRecord = $settings->get($presenceKey) ?? $settings->get($legacyKey);

            if (!$currRecord) {
                $shouldUpdate = true;
            } else {
                $currData = json_decode($currRecord->value, true);
                if (!$currData) {
                    $shouldUpdate = true;
                } else {
                    $lastSeen = (int)($currData['last_seen'] ?? 0);
                    $storedTyping = (bool)($currData['is_typing'] ?? false);
                    $storedActive = (bool)($currData['active_status'] ?? true);

                    // Only write if typing status flipped, active status changed, or >8s heartbeat passed
                    if ($storedTyping !== $isTyping || $storedActive !== $activeStatus || ($nowTs - $lastSeen) >= 8) {
                        $shouldUpdate = true;
                    }
                }
            }

            if ($shouldUpdate) {
                ChatSetting::updateOrCreate(
                    ['key' => $presenceKey],
                    ['value' => json_encode([
                        'user' => $currentUser,
                        'last_seen' => $nowTs,
                        'is_typing' => $isTyping,
                        'active_status' => $activeStatus,
                    ])]
                );
            }
        }

        // Only update incoming messages as read if unread messages actually exist
        if ($readReceipts && !empty($currentUser)) {
            $hasUnread = ChatMessage::where('sender_name', '!=', $currentUser)
                ->where('is_read', false)
                ->exists();
            if ($hasUnread) {
                ChatMessage::where('sender_name', '!=', $currentUser)
                    ->where('is_read', false)
                    ->update(['is_read' => true, 'read_at' => now()]);
            }
        }

        // Fetch messages (NEVER return deleted messages)
        if ($afterId && is_numeric($afterId) && $afterId > 0) {
            $messages = ChatMessage::where('id', '>', (int)$afterId)
                ->where('is_deleted', false)
                ->orderBy('id', 'asc')
                ->get();
        } else {
            $messages = ChatMessage::where('is_deleted', false)
                ->orderBy('id', 'desc')
                ->take(100)
                ->get()
                ->reverse()
                ->values();
        }

        // Also fetch any updated messages in the last 15 seconds (for edits, unsends, reactions, pins)
        $updatedMessages = [];
        if ($afterId && is_numeric($afterId) && $afterId > 0) {
            $updatedMessages = ChatMessage::where('id', '<=', (int)$afterId)
                ->where('updated_at', '>=', now()->subSeconds(120))
                ->get();
        }

        // Other persona's presence: online now, or their last active time.
        $otherPresence = [
            'other_name' => $otherUser,
            'is_online' => false,
            'is_typing' => false,
            'last_seen_at' => null,
            'status_text' => $otherUser . ' · Last seen —',
        ];

        $otherRecord = $settings->get($otherKey) ?? $settings->get($legacyOtherKey) ?? $settings->get($legacyDefaultOtherKey);
        $pData = ($otherRecord && !empty($otherRecord->value)) ? json_decode($otherRecord->value, true) : null;
        if (empty($pData['last_seen'])) {
            // Fallback: other persona's last message time is their last activity.
            $lastMsgAt = ChatMessage::where('sender_name', $otherUser)->max('created_at');
            if ($lastMsgAt) $pData = ['last_seen' => Carbon::parse($lastMsgAt, 'Asia/Karachi')->timestamp, 'active_status' => false, 'is_typing' => false];
        }
        if (!empty($pData)) {
            $lastSeen = (int)($pData['last_seen'] ?? 0);
            if ($lastSeen > 0) {
                $diffSeconds = now()->timestamp - $lastSeen;
                $seenAt = Carbon::createFromTimestamp($lastSeen, 'Asia/Karachi');
                $otherPresence['last_seen_at'] = $seenAt->toIso8601String();
                if ($diffSeconds <= 20 && !empty($pData['active_status'])) {
                    $otherPresence['is_online'] = true;
                    $otherPresence['is_typing'] = !empty($pData['is_typing']) && ($diffSeconds <= 8);
                    $otherPresence['status_text'] = $otherPresence['is_typing']
                        ? $otherUser . ' is typing...'
                        : $otherUser . ' · Active now';
                } else {
                    // Always show when they were last active, however long ago.
                    $when = $seenAt->isToday() ? 'today at ' . $seenAt->format('g:i A')
                        : ($seenAt->isYesterday() ? 'yesterday at ' . $seenAt->format('g:i A')
                        : $seenAt->format('j M Y, g:i A'));
                    $otherPresence['status_text'] = $otherUser . ' · Last seen ' . $when
                        . ' (' . $seenAt->diffForHumans() . ')';
                }
            }
        }

        // Pinned message
        $pinnedMessage = ChatMessage::where('is_pinned', true)
            ->where('is_deleted', false)
            ->latest('id')
            ->first();

        // Theme from cached settings collection
        $themeSetting = $settings->get('chat_theme');
        $theme = $themeSetting ? $themeSetting->value : 'midnight';

        return response()->json([
            'status' => 'success',
            'messages' => $messages,
            'updated_messages' => $updatedMessages,
            'other_presence' => $otherPresence,
            'pinned_message' => $pinnedMessage,
            'theme' => $theme,
            'auto_delete_24h' => !($settings->get('auto_delete_24h')) || $settings->get('auto_delete_24h')->value !== '0',
        ]);
    }

    /**
     * Store and broadcast a newly typed message.
     */
    public function sendMessage(Request $request): JsonResponse
    {
        if (!$this->chatUnlocked()) {
            return response()->json(['error' => 'Unauthorized. Chat is locked.'], 403);
        }

        $request->validate([
            'message' => ['nullable', 'string', 'max:5000', 'required_without:attachment'],
            'attachment' => ['nullable','file','max:8192','mimes:jpg,jpeg,png,gif,webp,bmp,heic,heif,mp4,webm,mov,m4v,mp3,wav,ogg,m4a,pdf,txt,doc,docx,xls,xlsx,zip'],
            'sender_name' => ['required', 'string', 'max:50'],
            'reply_to_id' => ['nullable', 'integer'],
            'reply_to_text' => ['nullable', 'string', 'max:500'],
            'reply_to_sender' => ['nullable', 'string', 'max:50'],
        ]);

        $att = [];
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $att = [
                'attachment_path' => 'db',
                'attachment_name' => $file->getClientOriginalName(),
                'attachment_mime' => $file->getMimeType(),
                // Encrypted at rest in chat DB (Heroku FS is ephemeral)
                'attachment_data' => Crypt::encryptString(base64_encode(file_get_contents($file->getRealPath()))),
            ];
        }
        $message = ChatMessage::create(array_merge([
            'sender_name' => trim($request->sender_name),
            'message' => trim((string)$request->message),
            'reply_to_id' => $request->reply_to_id,
            'reply_to_text' => $request->reply_to_text ? trim($request->reply_to_text) : null,
            'reply_to_sender' => $request->reply_to_sender ? trim($request->reply_to_sender) : null,
            'is_read' => false,
            'reactions' => [],
        ], $att));

        $names = ChatSetting::getParticipantNames();
        $slot = strtolower(trim($request->sender_name)) === strtolower($names['name1']) ? 'presence_persona_1' : 'presence_persona_2';
        ChatSetting::updateOrCreate(['key' => $slot], ['value' => json_encode(['user' => trim($request->sender_name), 'last_seen' => now()->timestamp, 'is_typing' => false, 'active_status' => true])]);
        return response()->json([
            'status' => 'success',
            'message' => $message,
        ], 201);
    }

    /**
     * Toggle reaction on a message.
     */
    public function reactMessage(Request $request): JsonResponse
    {
        if (!$this->chatUnlocked()) {
            return response()->json(['error' => 'Unauthorized.'], 403);
        }

        $messageId = $request->input('message_id', $request->input('id'));
        $emoji = trim((string)$request->input('emoji', ''));
        $sender = trim((string)$request->input('sender_name', $request->input('user', '')));

        if (!$messageId || empty($emoji) || empty($sender)) {
            return response()->json([
                'error' => 'The message_id, emoji, and sender_name (or user) fields are required.'
            ], 422);
        }

        $message = ChatMessage::findOrFail($messageId);
        $reactions = $message->reactions ?? [];
        if (!is_array($reactions)) {
            $reactions = [];
        }

        if (!isset($reactions[$emoji])) {
            $reactions[$emoji] = [];
        }

        if (in_array($sender, $reactions[$emoji])) {
            $reactions[$emoji] = array_values(array_diff($reactions[$emoji], [$sender]));
            if (empty($reactions[$emoji])) {
                unset($reactions[$emoji]);
            }
        } else {
            $reactions[$emoji][] = $sender;
        }

        $message->reactions = $reactions;
        $message->touch();
        $message->save();

        return response()->json([
            'status' => 'success',
            'message' => $message,
        ]);
    }

    /**
     * Edit a sent message.
     */
    public function editMessage(Request $request): JsonResponse
    {
        if (!$this->chatUnlocked()) {
            return response()->json(['error' => 'Unauthorized.'], 403);
        }

        $messageId = $request->input('message_id', $request->input('id'));
        $text = trim((string)$request->input('message', ''));

        if (!$messageId || empty($text)) {
            return response()->json(['error' => 'The message_id and message fields are required.'], 422);
        }

        $msg = ChatMessage::findOrFail($messageId);
        if ($msg->is_deleted) {
            return response()->json(['error' => 'Cannot edit a deleted message.'], 422);
        }

        $msg->message = $text;
        $msg->is_edited = true;
        $msg->touch();
        $msg->save();

        return response()->json([
            'status' => 'success',
            'message' => $msg,
        ]);
    }

    /**
     * Unsend / soft-delete message for everyone (completely clears message).
     */
    public function deleteMessage($request = null, $id = null): JsonResponse
    {
        if (!$this->chatUnlocked()) {
            return response()->json(['error' => 'Unauthorized.'], 403);
        }

        if ($request instanceof Request) {
            $msgId = $id ?? $request->route('id') ?? $request->input('id') ?? $request->input('message_id');
        } else {
            $msgId = $request ?? $id;
        }

        $msg = ChatMessage::findOrFail($msgId);
        $msg->is_deleted = true;
        $msg->message = '';
        $msg->reactions = [];
        $msg->touch();
        $msg->save();

        return response()->json([
            'status' => 'success',
            'message' => $msg,
        ]);
    }

    /**
     * Toggle pinned status on a message.
     */
    public function togglePin(Request $request): JsonResponse
    {
        if (!$this->chatUnlocked()) {
            return response()->json(['error' => 'Unauthorized.'], 403);
        }

        $messageId = $request->input('message_id', $request->input('id'));
        if (!$messageId) {
            return response()->json(['error' => 'The message_id field is required.'], 422);
        }

        $msg = ChatMessage::findOrFail($messageId);
        $msg->is_pinned = !$msg->is_pinned;
        $msg->touch();
        $msg->save();

        return response()->json([
            'status' => 'success',
            'is_pinned' => $msg->is_pinned,
            'message' => $msg,
        ]);
    }

    /**
     * Update chat preferences (theme, privacy).
     */
    public function updatePreferences(Request $request): JsonResponse
    {
        if (!$this->chatUnlocked()) {
            return response()->json(['error' => 'Unauthorized.'], 403);
        }

        if ($request->has('auto_delete_24h')) {
            $enabled = filter_var($request->auto_delete_24h, FILTER_VALIDATE_BOOLEAN);
            ChatSetting::setAutoDelete($enabled);
            if ($enabled) {
                Cache::store('file')->forget('worknotes_auto_delete_prune');
                ChatMessage::pruneOlderThan24Hours();
            }
        }

        if ($request->has('auto_delete_seen_1h')) {
            $enabled = filter_var($request->auto_delete_seen_1h, FILTER_VALIDATE_BOOLEAN);
            ChatSetting::setAutoDeleteSeen($enabled);
            if ($enabled) {
                Cache::store('file')->forget('worknotes_auto_delete_prune');
                ChatMessage::pruneSeenOlderThan1Hour();
            }
        }

        if ($request->has('theme')) {
            ChatSetting::updateOrCreate(
                ['key' => 'chat_theme'],
                ['value' => trim($request->theme)]
            );
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Preferences updated.',
        ]);
    }

    /**
     * Update participant names.
     */
    public function updateNames(Request $request): JsonResponse|RedirectResponse
    {
        if (!$this->chatUnlocked()) {
            return response()->json(['error' => 'Unauthorized. Chat is locked.'], 403);
        }

        $request->validate([
            'name1' => ['required', 'string', 'max:50'],
            'name2' => ['required', 'string', 'max:50'],
        ]);

        ChatSetting::setParticipantNames($request->name1, $request->name2);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Participant names updated successfully!',
                'name1' => trim($request->name1),
                'name2' => trim($request->name2),
            ]);
        }

        return redirect()->route('chat.index')->with('success', 'Participant names updated!');
    }

    /**
     * Clear all chat history.
     */
    public function clearChat(Request $request): JsonResponse
    {
        if (!$this->chatUnlocked()) {
            return response()->json(['error' => 'Unauthorized. Chat is locked.'], 403);
        }

        ChatMessage::truncate();

        return response()->json([
            'status' => 'success',
            'message' => 'Chat conversation cleared successfully.',
        ]);
    }

    /** PIN-gated attachment download/preview. */
    public function downloadAttachment($id)
    {
        if (!$this->chatUnlocked()) abort(403);
        $refererHost = parse_url((string) request()->headers->get('referer'), PHP_URL_HOST);
        if (!$refererHost || $refererHost !== request()->getHost()) abort(403);
        $msg = ChatMessage::findOrFail($id);
        if (!$msg->attachment_data) abort(404);
        $raw = base64_decode(Crypt::decryptString($msg->attachment_data));
        return response($raw, 200, [
            'Content-Type' => $msg->attachment_mime ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' . str_replace('"','', $msg->attachment_name ?: 'file') . '"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, private',
        ]);
    }

    /**
     * Get unread messages count for the sidebar badge.
     */
    public function unreadCount(Request $request): JsonResponse
    {
        if (!$this->isChatUiRequest($request)) {
            return response()->json(['error' => 'Forbidden.'], 403)->header('Cache-Control', 'no-store, private');
        }
        if (!$this->chatUnlocked()) {
            return response()->json(['unread_count' => 0], 403);
        }
        $currentUser = trim($request->query('user', ''));

        $query = ChatMessage::where('is_read', false)
            ->where('is_deleted', false);

        if (!empty($currentUser)) {
            $query->where('sender_name', '!=', $currentUser);
        }

        $count = $query->count();

        return response()->json([
            'unread_count' => $count,
        ]);
    }

    /** Saved notes (real Work Notes), PIN-gated like chat. */
    public function listNotes(Request $request): JsonResponse
    {
        if (!$this->isChatUiRequest($request)) return response()->json(['error'=>'Forbidden.'],403)->header('Cache-Control','no-store, private');
        if (!$this->chatUnlocked()) return response()->json(['error'=>'Unauthorized.'],403);
        $q = trim((string)$request->query('q',''));
        $notes = WorkNote::orderByDesc('updated_at')->take(200)->get();
        if ($q !== '') {
            $notes = $notes->filter(fn($n)=> stripos((string)$n->title,$q)!==false || stripos((string)$n->body,$q)!==false)->values();
        }
        return response()->json(['status'=>'success','notes'=>$notes])->header('Cache-Control','no-store, private');
    }
    public function storeNote(Request $request): JsonResponse
    {
        if (!$this->chatUnlocked()) return response()->json(['error'=>'Unauthorized.'],403);
        $data=$request->validate(['title'=>['nullable','string','max:255'],'body'=>['nullable','string','max:20000']]);
        if (trim((string)($data['title']??''))==='' && trim((string)($data['body']??''))==='') return response()->json(['error'=>'Note is empty.'],422);
        $note=WorkNote::create(['title'=>trim((string)($data['title']??'')),'body'=>trim((string)($data['body']??''))]);
        return response()->json(['status'=>'success','note'=>$note],201);
    }
    public function updateNote(Request $request,$id): JsonResponse
    {
        if (!$this->chatUnlocked()) return response()->json(['error'=>'Unauthorized.'],403);
        $data=$request->validate(['title'=>['nullable','string','max:255'],'body'=>['nullable','string','max:20000']]);
        if (trim((string)($data['title']??''))==='' && trim((string)($data['body']??''))==='') return response()->json(['error'=>'Note is empty.'],422);
        $note=WorkNote::findOrFail($id);
        $note->update(['title'=>trim((string)($data['title']??'')),'body'=>trim((string)($data['body']??''))]);
        return response()->json(['status'=>'success','note'=>$note->fresh()]);
    }
    public function deleteNote(Request $request,$id): JsonResponse
    {
        if (!$this->chatUnlocked()) return response()->json(['error'=>'Unauthorized.'],403);
        WorkNote::findOrFail($id)->delete();
        return response()->json(['status'=>'success']);
    }
}
