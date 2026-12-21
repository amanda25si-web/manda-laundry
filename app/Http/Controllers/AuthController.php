<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Log;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function index()
    {
        return view('auth.login');
    }

    // Memproses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect('/home');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau password salah!');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Berhasil logout!');
    }

    // Menampilkan halaman registrasi
    public function registerIndex()
    {
        return view('guest.register');
    }

    // Memproses registrasi pelanggan
    
// Memproses registrasi pelanggan
public function register(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|confirmed',
        'no_hp' => 'required|string|max:20',
        'alamat' => 'required|string',
    ]);

    DB::transaction(function () use ($request) {

        // Membuat akun pengguna
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'pelanggan',
        ]);

        // Membuat data pelanggan secara otomatis
        Pelanggan::create([
            'user_id' => $user->id,
            'nama' => $request->name,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);
    });

    // Mengirim link reset password seperti proses sebelumnya
    $status = Password::sendResetLink([
        'email' => $request->email,
    ]);

    return redirect()->route('login')
        ->with(
            'success',
            $status === Password::RESET_LINK_SENT
                ? 'Registrasi berhasil! Link reset password telah dikirim ke email Anda.'
                : 'Registrasi berhasil, tetapi link reset password gagal dikirim. Gunakan fitur Lupa Password.'
        );
}


    // Menampilkan halaman lupa password
    public function forgotPasswordIndex()
    {
        return view('guest.forgot-password');
    }

    // Mengirim link reset password
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Email tidak terdaftar.',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', 'Link reset password berhasil dikirim ke email Anda!')
            : back()->withErrors([
                'email' => 'Gagal mengirim link reset password. Silakan coba lagi.'
            ]);
    }

    // Menampilkan halaman reset password
    public function resetPasswordIndex(Request $request)
    {
        return view('guest.reset-password', [
            'token' => $request->token,
            'email' => $request->email,
        ]);
    }

    // Memproses reset password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function ($user, $password) {
                $user->forceFill([
                    'password' => $password,
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')
                ->with('success', 'Password berhasil diubah!')
            : back()->withErrors([
                'email' => 'Gagal mengubah password. Silakan coba lagi.'
            ]);
    }

        // Mengarahkan pengguna ke Google
public function redirectToGoogle()
{
    return Socialite::driver('google')->redirect();
}

// Memproses callback dari Google
public function handleGoogleCallback()
{
    try {
        $googleUser = Socialite::driver('google')->user();

        $user = User::where('google_id', $googleUser->getId())
            ->first();

        if (!$user) {
            $user = User::where('email', $googleUser->getEmail())
                ->first();
        }

        if (!$user) {
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'password' => Str::random(32),
                'role' => 'pelanggan',
            ]);
        } else {
            $user->google_id = $googleUser->getId();
            $user->save();
        }

        Auth::login($user);

        request()->session()->regenerate();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect('/home');

    } catch (\Exception $e) {
    Log::error('Google Login Error: ' . $e->getMessage());

    return redirect()->route('login')
        ->with('error', 'Login Google gagal: ' . $e->getMessage());
}
}
}
