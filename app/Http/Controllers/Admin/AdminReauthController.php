<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsureAdminSensitiveUnlocked;
use App\Models\AdminAuditLog;
use App\Support\AdminAuthLockout;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminReauthController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {        if ($request->session()->get(EnsureAdminSensitiveUnlocked::SESSION_KEY)) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.reauth', [
            'user' => $request->user(),
        ]);
    }

    public function confirm(Request $request): RedirectResponse
    {        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $ip = $request->ip();
        $user = $request->user();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            AdminAuthLockout::registerFailure($ip);
            AdminAuditLog::record($user, 'reauth_failed', [
                'email' => $user?->email,
                'ip' => $ip,
            ]);

            throw ValidationException::withMessages([
                'password' => 'Şifre hatalı.',
            ]);
        }

        AdminAuthLockout::clearFailures($ip);

        $request->session()->put(EnsureAdminSensitiveUnlocked::SESSION_KEY, true);

        AdminAuditLog::record($user, 'reauth_ok', [
            'email' => $user->email,
            'ip' => $ip,
        ]);

        return redirect()->intended(route('admin.dashboard'));
    }
}
