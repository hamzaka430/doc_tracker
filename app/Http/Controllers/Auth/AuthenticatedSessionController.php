<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Mail\NewLoginAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $this->sendLoginAlert($request);

        return redirect()->intended(route('products.index', absolute: false));
    }

    /**
     * Email the account holder about the new login.
     *
     * Only sends when a real mailer is configured (MAIL_MAILER=smtp etc.);
     * with the log/array mailer nothing leaves the server, so we skip
     * instead of pretending an alert was sent. A mail failure must
     * never block the login itself.
     */
    protected function sendLoginAlert(Request $request): void
    {
        $user = $request->user();

        if (! $user || ! $user->email) {
            return;
        }

        if (in_array(config('mail.default'), ['log', 'array'], true)) {
            return;
        }

        try {
            Mail::to($user->email)->send(new NewLoginAlert(
                loginTime: now('Asia/Karachi')->format('d M Y, h:i A'),
                ipAddress: $request->ip() ?? 'unknown',
                userAgent: $request->userAgent() ?? 'unknown',
            ));
        } catch (\Throwable $e) {
            Log::warning('New login alert email failed: '.$e->getMessage());
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
