{{-- Active sessions: har system jahan account login hai --}}
@if(session('status') === 'other-sessions-logged-out')
    <div class="alert alert-success">Baqi saaray sessions logout kar diye gaye hain.</div>
@endif

@if($activeSessions->isEmpty())
    <p class="text-muted mb-0">Koi active session nahi mila.</p>
@else
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-3">
            <thead>
                <tr>
                    <th>Device / Browser</th>
                    <th>IP Address</th>
                    <th>Last Active</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($activeSessions as $session)
                    @php
                        $ua = $session->user_agent ?? '';
                        $browser = str_contains($ua, 'Edg/') ? 'Edge'
                            : (str_contains($ua, 'OPR/') ? 'Opera'
                            : (str_contains($ua, 'Chrome/') ? 'Chrome'
                            : (str_contains($ua, 'Firefox/') ? 'Firefox'
                            : (str_contains($ua, 'Safari/') ? 'Safari' : 'Browser'))));
                        $os = str_contains($ua, 'Windows') ? 'Windows'
                            : (str_contains($ua, 'Android') ? 'Android'
                            : (str_contains($ua, 'iPhone') || str_contains($ua, 'iPad') ? 'iOS'
                            : (str_contains($ua, 'Mac OS') ? 'macOS'
                            : (str_contains($ua, 'Linux') ? 'Linux' : 'Unknown OS'))));
                    @endphp
                    <tr>
                        <td>{{ $browser }} on {{ $os }}</td>
                        <td>{{ $session->ip_address ?? '—' }}</td>
                        <td>{{ \Illuminate\Support\Carbon::createFromTimestamp($session->last_activity, 'Asia/Karachi')->format('d M Y, h:i A') }} PKT</td>
                        <td>
                            @if($session->id === $currentSessionId)
                                <span class="badge bg-success">This device</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($activeSessions->count() > 1)
        <form method="POST" action="{{ route('profile.sessions.destroy-others') }}"
              onsubmit="return confirm('Baqi saaray systems se logout kar dein?')">
            @csrf
            <div class="mb-2">
                <label for="sessions_password" class="form-label small">Confirm karne ke liye apna password likhein</label>
                <input type="password" id="sessions_password" name="password" class="form-control" required autocomplete="current-password">
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-outline-danger btn-sm">Logout other sessions</button>
        </form>
    @endif
@endif
