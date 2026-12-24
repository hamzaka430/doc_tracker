<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

class ChatMessage extends Model
{
    use HasFactory;

    /**
     * Use the dedicated Aiven MySQL connection for all chat data.
     * This keeps chat queries off JawsDB (which has a 3600 query/hour limit).
     */
    protected $connection = 'mysql_chat';

    protected $fillable = [
        'sender_name',
        'message',
        'attachment_path','attachment_name','attachment_mime','attachment_data',
        'is_read','read_at',
        'reactions',
        'reply_to_id',
        'reply_to_text',
        'reply_to_sender',
        'is_edited',
        'is_deleted',
        'is_pinned',
    ];

    protected $hidden = ['attachment_data'];
    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'is_edited' => 'boolean',
        'is_deleted' => 'boolean',
        'is_pinned' => 'boolean',
        'reactions' => 'array',
    ];

    // Encrypt message + reply text at rest; legacy plaintext reads back unchanged.
    public function setMessageAttribute($v): void { $this->attributes['message'] = ($v === null || $v === '') ? $v : Crypt::encryptString($v); }
    public function getMessageAttribute($v) { if (!$v) return $v; try { return Crypt::decryptString($v); } catch (DecryptException) { return $v; } }
    public function setReplyToTextAttribute($v): void { $this->attributes['reply_to_text'] = ($v === null || $v === '') ? $v : Crypt::encryptString($v); }
    public function getReplyToTextAttribute($v) { if (!$v) return $v; try { return Crypt::decryptString($v); } catch (DecryptException) { return $v; } }

    /** Delete seen messages (with attachments) 1 hour after they were read. */
    public static function pruneSeenOlderThan1Hour(): int
    {
        $ids = static::where('is_read', true)->whereNotNull('read_at')
            ->where('read_at', '<', now()->subHour())->pluck('id');
        return static::deleteWithReplyCleanup($ids);
    }

    /** Delete messages (with their attachments) older than 24 hours. Returns count. */
    public static function pruneOlderThan24Hours(): int
    {
        $cutoff = now()->subHours(24);
        $ids = static::where('created_at', '<', $cutoff)->pluck('id');
        return static::deleteWithReplyCleanup($ids);
    }

    private static function deleteWithReplyCleanup($ids): int
    {
        if ($ids->isEmpty()) return 0;
        // Replies to pruned messages lose their quoted snapshot too.
        static::whereIn('reply_to_id', $ids)->update([
            'reply_to_id' => null, 'reply_to_text' => null, 'reply_to_sender' => null,
        ]);
        return static::whereIn('id', $ids)->delete();
    }

    protected $appends = [
        'formatted_time',
        'date_label',
    ];

    /**
     * Get user-friendly time string (e.g. 5:45 PM).
     */
    public function getFormattedTimeAttribute(): string
    {
        return $this->created_at ? $this->created_at->copy()->setTimezone('Asia/Karachi')->format('g:i A') : '';
    }

    /**
     * Get user-friendly date group (e.g. Today, Yesterday, or Sep 10, 2026).
     */
    public function getDateLabelAttribute(): string
    {
        if (!$this->created_at) {
            return '';
        }

        if ($this->created_at->isToday()) {
            return 'Today';
        }

        if ($this->created_at->isYesterday()) {
            return 'Yesterday';
        }

        return $this->created_at->format('l, M j, Y');
    }
}
