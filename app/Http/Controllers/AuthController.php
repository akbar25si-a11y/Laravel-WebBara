<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function home()
    {
        return view('Guest.home');
    }

    /* ---------------------------- LOGIN ---------------------------- */

    public function showLogin()
    {
        return view('Guest.auth');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // data tambahan di session (terpisah dari status login)
            session(['last_login' => now()->format('d M Y H:i')]);

            // role dibaca otomatis -> arahkan ke dashboard sesuai role
            $tujuan = Auth::user()->role === 'Admin'
                ? route('dashboard')
                : route('guest.dashboard');

            return redirect($tujuan)
                ->with('success', 'Login berhasil sebagai ' . Auth::user()->role . '!');
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah'])
            ->onlyInput('email');
    }

    /* --------------------------- REGISTER -------------------------- */

    public function showRegister()
    {
        return view('Guest.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],   // di-hash otomatis oleh casts() pada Model User
            'role'     => 'Pelanggan',         // register selalu jadi Pelanggan (Admin hanya via Seeder)
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil, silakan login.');
    }

    /* ------------------------ LUPA PASSWORD ------------------------ */

    public function showForgotPassword()
    {
        return view('Guest.forgot-password');
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email|exists:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'email.exists' => 'Email tidak terdaftar.',
        ]);

        $user = User::where('email', $data['email'])->firstOrFail();
        $user->password = $data['password'];   // di-hash otomatis oleh casts()
        $user->save();

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset, silakan login dengan password baru.');
    }

    /* ---------------------------- LOGOUT --------------------------- */

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }
}
