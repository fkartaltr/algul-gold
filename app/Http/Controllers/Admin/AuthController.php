<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\User;
use App\Support\AdminAuthLockout;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $ip = $request->ip();

        $email = $this->resolveAdminEmail($credentials['username']);
        $user = User::query()
            ->where('is_admin', true)
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        $ok = $user && Hash::check($credentials['password'], $user->password);

        if (! $ok) {
            AdminAuthLockout::registerFailure($ip);
            AdminAuditLog::record(null, 'login_failed', [
                'ip' => $ip,
                'email_attempt' => $email,
            ]);

            return back()
                ->withErrors(['username' => 'Kullanıcı adı veya şifre hatalı.'])
                ->onlyInput('username');
        }

        AdminAuthLockout::clearFailures($ip);

        Auth::login($user);
        $request->session()->regenerate();

        AdminAuditLog::record($user, 'login', [
            'email' => $user->email,
            'name' => $user->name,
        ]);

        return redirect()->route('admin.reauth');
    }

    /**
     * "fatih" veya "fatih@algul.local" → tek e-posta.
     */
    private function resolveAdminEmail(string $username): string
    {
        $login = Str::lower(trim($username));
        if (str_contains($login, '@')) {
            return $login;
        }

        return $login.'@algul.local';
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user) {
            AdminAuditLog::record($user, 'logout', [
                'email' => $user->email,
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
