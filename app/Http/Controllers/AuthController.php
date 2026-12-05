<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Halaman login
    public function showLogin(): View
    {
        return view('auth.form', [
            'mode' => 'login',
        ]);
    }

    // Halaman registrasi
    public function showRegister(): View
    {
        return view('auth.form', [
            'mode' => 'register',
        ]);
    }

    // Proses login
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['email'] = Str::lower(
            trim($credentials['email'])
        );

        if (Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            $request->session()->regenerate();

            return redirect()->intended(
                route('dashboard')
            );
        }

        return back()
            ->withErrors([
                'email' => 'Email atau kata sandi salah.',
            ])
            ->onlyInput('email');
    }

    // Proses registrasi
    public function register(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => Str::lower(
                trim((string) $request->input('email'))
            ),
            'handle' => Str::lower(
                trim((string) $request->input('handle'))
            ) ?: null,
        ]);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:80',
            ],

            'handle' => [
                'nullable',
                'string',
                'max:40',
                'regex:/^[a-z0-9_]+$/',
                'unique:users,handle',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:6',
                'confirmed',
            ],
        ]);

        $handle = $validated['handle']
            ?? $this->generateHandle($validated['name']);

        // Membuat akun baru
        $user = new User();

        $user->fill([
            'name' => trim($validated['name']),
            'email' => $validated['email'],
            'handle' => $handle,
            'password' => $validated['password'],
        ]);

        // Hak akses dan tipe akun ditentukan server
        $user->forceFill([
            'role' => 'user',
            'account_type' => 'normal',
            'active_mode' => 'client',
            'onboarded' => false,
        ]);

        $user->save();

        // Langsung login setelah registrasi
        Auth::login($user);

        $request->session()->regenerate();

        // Jika registrasi berasal dari aksi yang membutuhkan login,
        // lanjutkan ke tujuan semula setelah akun berhasil dibuat.
        return redirect()->intended(route('dashboard'));
    }

    // Membuat handle otomatis jika tidak diisi
    private function generateHandle(string $name): string
    {
        $base = Str::slug($name, '_');

        if ($base === '') {
            $base = 'user';
        }

        $base = substr($base, 0, 40);

        $candidate = $base;
        $number = 1;

        while (User::where('handle', $candidate)->exists()) {
            $suffix = '_' . $number++;

            $candidate = substr(
                $base,
                0,
                40 - strlen($suffix)
            ) . $suffix;
        }

        return $candidate;
    }

    // Proses logout
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('dashboard');
    }
}