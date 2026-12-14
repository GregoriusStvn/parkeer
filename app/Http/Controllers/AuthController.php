<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectUserByRole(Auth::user());
        }

        return view('login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $attemptData = [
            'username' => trim($credentials['username']),
            'password' => $credentials['password'],
        ];

        if (Auth::attempt($attemptData, $request->boolean('remember'))) {
            $user = Auth::user();

            if (!$user->status_aktif) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                LogAktivitas::record(
                    $user->id,
                    'auth',
                    "Login ditolak (akun nonaktif): {$user->username}",
                    ['username' => $user->username],
                    $request->ip()
                );

                return back()
                    ->withErrors(['username' => 'Akun Anda nonaktif. Silakan hubungi administrator.'])
                    ->withInput($request->only('username'));
            }

            $request->session()->regenerate();
            $user->forceFill(['last_login_at' => now()])->save();

            LogAktivitas::record(
                $user->id,
                'auth',
                "Login berhasil sebagai {$user->role}: {$user->nama_lengkap}",
                ['username' => $user->username, 'role' => $user->role],
                $request->ip()
            );

            return $this->redirectUserByRole($user);
        }

        return back()
            ->withErrors(['username' => 'Username atau password salah.'])
            ->withInput($request->only('username'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user) {
            LogAktivitas::record(
                $user->id,
                'auth',
                "Logout: {$user->nama_lengkap} ({$user->username})",
                ['username' => $user->username],
                $request->ip()
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }

    private function redirectUserByRole($user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'petugas' => redirect()->route('petugas.dashboard'),
            'owner' => redirect()->route('laporan.index'),
            default => redirect()->route('login'),
        };
    }
}
