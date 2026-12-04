<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // KF-02: halaman dan proses login (admin dan relawan memakai halaman yang sama)
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'required' => ':attribute wajib diisi.',
            'email'    => 'Format :attribute tidak valid.',
        ], [
            'email'    => 'Email',
            'password' => 'Kata sandi',
        ]);

        try {
            if (Auth::attempt($credentials, $request->boolean('remember'))) {
                $request->session()->regenerate();

                return redirect()->intended('/home')
                    ->with('status', 'Selamat datang kembali, ' . Auth::user()->name . '.');
            }
        } catch (\RuntimeException $e) {
            // Kata sandi tersimpan bukan hash bcrypt (misalnya data diisi manual di database)
            report($e);
        }

        // Akun yang dibuat lewat Google tidak punya kata sandi lokal
        $user = User::where('email', $credentials['email'])->first();
        if ($user && $user->google_id && empty($user->getAuthPassword())) {
            return back()
                ->withErrors(['email' => 'Akun ini terdaftar lewat Google. Silakan masuk dengan tombol Google.'])
                ->onlyInput('email');
        }

        return back()
            ->withErrors(['email' => 'Email atau kata sandi salah.'])
            ->onlyInput('email');
    }

    // KF-01: registrasi akun relawan
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:100', 'unique:users,email'],
            'phone'    => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'password' => ['required', 'confirmed', 'min:8'],
        ], [
            'required'   => ':attribute wajib diisi.',
            'email'      => 'Format :attribute tidak valid.',
            'unique'     => ':attribute sudah terdaftar. Silakan masuk.',
            'confirmed'  => 'Konfirmasi :attribute tidak cocok.',
            'max.string' => ':attribute maksimal :max karakter.',
            'min.string' => ':attribute minimal :min karakter.',
            'regex'      => 'Format :attribute tidak valid (hanya angka, +, spasi, atau tanda hubung).',
        ], [
            'name'     => 'Nama',
            'email'    => 'Email',
            'phone'    => 'Nomor telepon',
            'password' => 'Kata sandi',
        ]);

        // Peran SELALU relawan dan tidak pernah diambil dari input form
        $user = new User();
        $user->forceFill([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $data['phone'],
            'password' => Hash::make($data['password']),
            'role'     => 'relawan',
        ])->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/home')
            ->with('status', 'Akun berhasil dibuat. Selamat datang di ASTERA, ' . $user->name . '!');
    }

    // KF-03: logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Flash ditulis SETELAH invalidate() supaya masuk ke sesi yang baru
        return redirect('/login')->with('status', 'Kamu sudah keluar. Sampai jumpa lagi!');
    }
}
