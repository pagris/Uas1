<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View
    {
        $redirect = (string) $request->query('redirect', '');
        if ($redirect !== '' && $this->isSafeRedirect($redirect, $request)) {
            $request->session()->put('url.intended', $redirect);
        }

        $fromDetail = $request->boolean('from_detail') || str_contains($redirect, '/games/');
        $collageGames = Game::latest()->take(6)->get();

        return view('auth.login', [
            'fromDetail' => $fromDetail,
            'collageGames' => $collageGames,
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password tidak sesuai.'])
                ->onlyInput('email');
        }

        $user = $request->user();
        if ($user?->isAdmin()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.login')
                ->withErrors(['email' => 'Silakan masuk melalui halaman login Admin.'])
                ->withInput(['email' => $credentials['email']]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function showRegister(): View
    {
        $collageGames = Game::latest()->take(6)->get();

        return view('auth.register', [
            'collageGames' => $collageGames,
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'pengunjung',
        ]);

        return redirect()
            ->route('login')
            ->with('status', 'Akun berhasil dibuat. Silakan masuk.')
            ->withInput(['email' => $validated['email']]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function isSafeRedirect(string $url, Request $request): bool
    {
        if (
            str_starts_with($url, '/')
            && ! str_starts_with($url, '//')
            && ! str_contains($url, '\\')
        ) {
            return true;
        }

        $parsed = parse_url($url);
        if (
            ! is_array($parsed)
            || ! isset($parsed['scheme'], $parsed['host'])
            || isset($parsed['user'])
            || isset($parsed['pass'])
        ) {
            return false;
        }

        $scheme = strtolower($parsed['scheme']);
        if (! in_array($scheme, ['http', 'https'], true)) {
            return false;
        }

        $port = $parsed['port'] ?? ($scheme === 'https' ? 443 : 80);

        return strcasecmp($parsed['host'], $request->getHost()) === 0
            && $scheme === $request->getScheme()
            && $port === $request->getPort();
    }
}
