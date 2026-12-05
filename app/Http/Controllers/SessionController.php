<?php

namespace App\Http\Controllers;

use App\Models\LoginHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class SessionController extends Controller
{

    public function login(){
        return view('admin.login');
    }

    public function create(Request $request){
        // 1. Rate Limiting protection against brute-force attacks
        $this->ensureIsNotRateLimited($request);

        $attributes = $request->validate([
            "email" => ['required', 'email'],
            "password" => ['required']
        ]);

        $remember = $request->has('remember');

        if(Auth::attempt($attributes, $remember)){
            RateLimiter::clear($this->throttleKey($request));
            $request->session()->regenerate();

            // Record login history
            $this->recordLogin($request);

            return redirect()->intended('/admin');
        }

        // Hit rate limiter on failed attempt
        RateLimiter::hit($this->throttleKey($request));

        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }

    public function logout(Request $request){
        // Record logout time for current session
        if (Auth::check()) {
            $this->recordLogout();
        }

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    protected function recordLogin(Request $request): void
    {
        $user = Auth::user();
        $userAgent = $request->userAgent();

        // Parse device/browser/OS from user agent (simple parsing)
        $device = $this->parseDevice($userAgent);
        $browser = $this->parseBrowser($userAgent);
        $os = $this->parseOS($userAgent);

        // Mark previous sessions as not current
        LoginHistory::where('user_id', $user->id)
            ->where('is_current', true)
            ->update(['is_current' => false]);

        LoginHistory::create([
            'user_id' => $user->id,
            'ip_address' => $request->ip(),
            'user_agent' => $userAgent,
            'device' => $device,
            'browser' => $browser,
            'os' => $os,
            'location' => $this->getLocation($request->ip()),
            'logged_in_at' => now(),
            'is_current' => true,
        ]);
    }

    protected function recordLogout(): void
    {
        $user = Auth::user();
        LoginHistory::where('user_id', $user->id)
            ->where('is_current', true)
            ->update([
                'logged_out_at' => now(),
                'is_current' => false,
            ]);
    }

    protected function parseDevice(string $ua): string
    {
        if (preg_match('/mobile|android|iphone|ipod/i', $ua)) return 'mobile';
        if (preg_match('/tablet|ipad/i', $ua)) return 'tablet';
        return 'desktop';
    }

    protected function parseBrowser(string $ua): string
    {
        if (preg_match('/edg/i', $ua)) return 'Edge';
        if (preg_match('/chrome/i', $ua)) return 'Chrome';
        if (preg_match('/firefox/i', $ua)) return 'Firefox';
        if (preg_match('/safari/i', $ua)) return 'Safari';
        if (preg_match('/opera|opr/i', $ua)) return 'Opera';
        return 'Unknown';
    }

    protected function parseOS(string $ua): string
    {
        if (preg_match('/windows nt 10/i', $ua)) return 'Windows 10';
        if (preg_match('/windows nt 11/i', $ua)) return 'Windows 11';
        if (preg_match('/macintosh|mac os x/i', $ua)) return 'macOS';
        if (preg_match('/linux/i', $ua)) return 'Linux';
        if (preg_match('/android/i', $ua)) return 'Android';
        if (preg_match('/iphone|ipad|ipod/i', $ua)) return 'iOS';
        return 'Unknown';
    }

    protected function getLocation(string $ip): ?string
    {
        // For local/development IPs, return local
        if (in_array($ip, ['127.0.0.1', '::1']) || str_starts_with($ip, '192.168.') || str_starts_with($ip, '10.') || str_starts_with($ip, '172.')) {
            return 'Local Network';
        }
        // In production, you could use an IP geolocation service
        return 'Unknown';
    }

    protected function ensureIsNotRateLimited(Request $request): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey($request), 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey($request));

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    protected function throttleKey(Request $request): string
    {
        return Str::lower($request->input('email')) . '|' . $request->ip();
    }

}
