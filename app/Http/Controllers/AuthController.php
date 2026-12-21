<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function storeRegister(Request $request)
    {
        $data = $request->validate([
            'nama_pengguna' => 'required|string|max:255',
            'email' => 'required|email|unique:pengguna,email',
            'recovery_pin' => 'required|digits:6|confirmed',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $pengguna = Pengguna::create([
            'nama_pengguna' => $data['nama_pengguna'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'recovery_pin' => Hash::make($data['recovery_pin']),
        ]);

        Auth::login($pengguna);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    // STEP 1: form email + PIN
    public function forgotPassword(Request $request)
    {
        // Jika sudah verifikasi PIN sebelumnya, boleh lanjut ke form reset
        if ($request->session()->has('password_reset_verified')) {
            return redirect()->route('password.reset.form');
        }

        return view('auth.forgot-password');
    }

    // STEP 1 submit: verifikasi email + PIN
    public function verifyRecoveryPin(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'recovery_pin' => 'required|digits:6',
        ]);

        $pengguna = Pengguna::where('email', $data['email'])->first();

        if (!$pengguna) {
            return back()
                ->withErrors(['email' => 'Email tidak ditemukan.'])
                ->withInput($request->only('email'));
        }

        if (empty($pengguna->recovery_pin)) {
            return back()
                ->withErrors(['recovery_pin' => 'PIN pemulihan belum diatur untuk akun ini. Silakan login lalu atur PIN di menu Pengaturan PIN.'])
                ->withInput($request->only('email'));
        }

        if (!Hash::check($data['recovery_pin'], $pengguna->recovery_pin)) {
            return back()
                ->withErrors(['recovery_pin' => 'PIN pemulihan salah.'])
                ->withInput($request->only('email'));
        }

        $request->session()->put('password_reset_verified', [
            'pengguna_id' => $pengguna->id,
            'email' => $pengguna->email,
            'verified_at' => now()->timestamp,
        ]);

        return redirect()->route('password.reset.form')
            ->with('status', 'PIN terverifikasi. Silakan buat password baru.');
    }

    // STEP 2: form password baru (hanya jika sudah verifikasi PIN)
    public function showResetPasswordForm(Request $request)
    {
        $reset = $request->session()->get('password_reset_verified');

        if (!$this->isValidResetSession($reset)) {
            $request->session()->forget('password_reset_verified');
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Silakan verifikasi email dan PIN terlebih dahulu.']);
        }

        return view('auth.reset-password', [
            'email' => $reset['email'],
        ]);
    }

    // STEP 2 submit: simpan password baru
    public function resetPassword(Request $request)
    {
        $reset = $request->session()->get('password_reset_verified');

        if (!$this->isValidResetSession($reset)) {
            $request->session()->forget('password_reset_verified');
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Sesi verifikasi habis. Silakan verifikasi PIN lagi.']);
        }

        $data = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $pengguna = Pengguna::where('id', $reset['pengguna_id'])
            ->where('email', $reset['email'])
            ->first();

        if (!$pengguna) {
            $request->session()->forget('password_reset_verified');
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Akun tidak ditemukan. Silakan ulangi proses reset.']);
        }

        $pengguna->password = Hash::make($data['password']);
        $pengguna->save();

        $request->session()->forget('password_reset_verified');

        return redirect()->route('login')->with('status', 'Password berhasil direset. Silakan login.');
    }

    private function isValidResetSession($reset): bool
    {
        if (!is_array($reset)) {
            return false;
        }

        if (empty($reset['pengguna_id']) || empty($reset['email']) || empty($reset['verified_at'])) {
            return false;
        }

        // Kedaluwarsa 10 menit
        return (now()->timestamp - (int) $reset['verified_at']) <= 600;
    }

    public function recoveryPin()
    {
        return view('auth.recovery-pin');
    }

    public function saveRecoveryPin(Request $request)
    {
        $data = $request->validate([
            'recovery_pin' => 'required|digits:6|confirmed',
        ]);

        $user = $request->user();
        $user->recovery_pin = Hash::make($data['recovery_pin']);
        $user->save();

        return back()->with('status', 'PIN pemulihan berhasil disimpan.');
    }
}