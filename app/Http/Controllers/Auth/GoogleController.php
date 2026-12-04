<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            report($e); // tercatat di storage/logs/laravel.log

            $pesan = 'Login dengan Google gagal. Silakan coba lagi.';

            // Rincian hanya tampil saat APP_DEBUG=true (lingkungan pengembangan)
            if (config('app.debug')) {
                $pesan .= ' [' . class_basename($e) . ': ' . Str::limit($e->getMessage(), 220) . ']';
            }

            return redirect()->route('login')->withErrors(['email' => $pesan]);
        }

        $user = User::where('google_id', $google->getId())->first();

        if (! $user) {
            // Email sudah dipakai akun manual (termasuk admin): jangan ditautkan otomatis
            if (User::where('email', $google->getEmail())->exists()) {
                return redirect()->route('login')->withErrors([
                    'email' => 'Email ini sudah terdaftar. Silakan masuk dengan email dan kata sandi.',
                ]);
            }

            // Akun baru selalu berperan relawan
            $user = new User();
            $user->forceFill([
                'name'      => $google->getName() ?: $google->getEmail(),
                'email'     => $google->getEmail(),
                'google_id' => $google->getId(),
                'password'  => null,
                'role'      => 'relawan',
            ])->save();
        }

        Auth::login($user);
        request()->session()->regenerate();

        return redirect('/home')->with('status', 'Selamat datang, ' . $user->name . '.');
    }
}
