<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'activeSessions' => $this->activeSessions($request),
            'currentSessionId' => $request->session()->getId(),
        ]);
    }

    /**
     * The user's active database sessions (empty unless the database
     * session driver is in use).
     */
    protected function activeSessions(Request $request)
    {
        if (config('session.driver') !== 'database' || ! Schema::hasTable('sessions')) {
            return collect();
        }

        $cutoff = now()->subMinutes((int) config('session.lifetime', 120))->timestamp;

        return DB::table('sessions')
            ->where('user_id', $request->user()->id)
            ->where('last_activity', '>=', $cutoff)
            ->orderByDesc('last_activity')
            ->get(['id', 'ip_address', 'user_agent', 'last_activity']);
    }

    /**
     * Log out every other session of the account.
     */
    public function destroyOtherSessions(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        if (config('session.driver') === 'database' && Schema::hasTable('sessions')) {
            DB::table('sessions')
                ->where('user_id', $request->user()->id)
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }

        // Also invalidate remember-me cookies issued to other browsers.
        Auth::logoutOtherDevices($request->input('password'));

        return Redirect::route('profile.edit')->with('status', 'other-sessions-logged-out');
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        $disk = config('filesystems.default', 'public');

        Auth::logout();

        if ($user->avatar) {
            Storage::disk($disk)->delete($user->avatar);
        }

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Update the user's avatar.
     */
    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'], // max 2MB
        ]);

        $user = $request->user();
        $default = config('filesystems.default', 'public');
        $disk = $default === 'local' ? 'public' : $default;

        try {
            $path = $request->file('avatar')->store('avatars', $disk);

            if (!$path) {
                return back()->withErrors(['avatar' => 'Failed to upload image to storage. Please try again.']);
            }

            // Delete old avatar if it exists
            if ($user->avatar) {
                try {
                    Storage::disk($disk)->delete($user->avatar);
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning("Failed to delete old avatar {$user->avatar}: " . $e->getMessage());
                }
            }

            $user->update(['avatar' => $path]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Avatar upload failed: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['avatar' => 'Upload failed: ' . $e->getMessage()]);
        }

        return back()->with('status', 'avatar-updated');
    }

    /**
     * Delete the user's avatar.
     */
    public function destroyAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();
        $default = config('filesystems.default', 'public');
        $disk = $default === 'local' ? 'public' : $default;

        if ($user->avatar) {
            try {
                Storage::disk($disk)->delete($user->avatar);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning("Failed to delete avatar {$user->avatar}: " . $e->getMessage());
            }
            $user->update(['avatar' => null]);
        }

        return back()->with('status', 'avatar-deleted');
    }
}
