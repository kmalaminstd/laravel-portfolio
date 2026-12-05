<?php

namespace App\Http\Controllers;

use App\Models\LoginHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SecurityController extends Controller
{
    /**
     * Display security settings.
     */
    public function index()
    {
        $user = Auth::user();

        // Get current session
        $currentSession = LoginHistory::where('user_id', $user->id)
            ->where('is_current', true)
            ->first();

        // Get recent login history
        $loginHistory = LoginHistory::where('user_id', $user->id)
            ->orderByDesc('logged_in_at')
            ->take(20)
            ->get();

        return view('admin.security', [
            'user' => $user,
            'currentSession' => $currentSession,
            'loginHistory' => $loginHistory,
            'pageTitle' => 'Security Settings',
            'breadcrumbs' => [['label' => 'Settings'], ['label' => 'Security']],
        ]);
    }

    /**
     * Update password.
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required|string',
            'password' => ['required', 'confirmed', Password::min(8)
                ->mixedCase()
                ->numbers()
                ->symbols()
                ->uncompromised()],
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Optionally revoke other sessions
        if ($request->boolean('revoke_sessions')) {
            Auth::logoutOtherDevices($request->password);
            // Mark other sessions as not current
            LoginHistory::where('user_id', $user->id)
                ->where('is_current', true)
                ->where('id', '!=', $currentSession?->id)
                ->update(['is_current' => false]);
        }

        return back()->with('success', 'Password updated successfully.');
    }

    /**
     * Revoke all other sessions.
     */
    public function revokeSessions(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'password' => 'required|string',
        ]);

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Password is incorrect.']);
        }

        Auth::logoutOtherDevices($request->password);

        LoginHistory::where('user_id', $user->id)
            ->where('is_current', true)
            ->update(['is_current' => false]);

        return back()->with('success', 'All other sessions have been revoked.');
    }

    /**
     * Revoke a specific session.
     */
    public function revokeSession(Request $request, LoginHistory $session)
    {
        $user = Auth::user();

        if ($session->user_id !== $user->id) {
            abort(403);
        }

        if ($session->is_current) {
            return back()->with('error', 'Cannot revoke current session.');
        }

        $session->update(['is_current' => false]);

        return back()->with('success', 'Session revoked.');
    }
}