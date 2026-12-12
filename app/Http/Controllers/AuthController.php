<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\WelcomeUser;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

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

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],   // di-hash otomatis oleh casts() pada Model User
            'role'     => 'Pelanggan',         // register selalu jadi Pelanggan (Admin hanya via Seeder)
        ]);

        $this->kirimEmailSelamatDatang($user);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil, silakan login. Cek juga email Anda.');
    }

    // Kegagalan SMTP dicatat di log, tidak membatalkan registrasi
    private function kirimEmailSelamatDatang(User $user): void
    {
        try {
            $user->notify(new WelcomeUser());
        } catch (Throwable $e) {
            report($e);
        }
    }

    /* ------------------------- LOGIN GOOGLE ------------------------ */

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('login')
                ->withErrors(['email' => 'Login dengan Google gagal, silakan coba lagi.']);
        }

        // hanya terima email yang sudah diverifikasi Google
        if (!$googleUser->getEmail() || !($googleUser->user['email_verified'] ?? false)) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Email Google belum terverifikasi.']);
        }

        // cari user berdasarkan email, kalau belum ada daftarkan sebagai Pelanggan
        $user = User::firstOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name'     => $googleUser->getName() ?: $googleUser->getEmail(),
                'password' => Str::random(32),
                'role'     => 'Pelanggan',
            ]
        );

        if ($user->wasRecentlyCreated) {
            $this->kirimEmailSelamatDatang($user);
        }

        Auth::login($user);
        $request->session()->regenerate();
        session(['last_login' => now()->format('d M Y H:i')]);

        $tujuan = $user->role === 'Admin' ? route('dashboard') : route('guest.dashboard');

        return redirect($tujuan)->with('success', 'Login Google berhasil sebagai ' . $user->role . '!');
    }

    /* ------------------------ LUPA PASSWORD ------------------------ */

    public function showForgotPassword()
    {
        return view('Guest.forgot-password');
    }

    // Lupa password: kirim link ke email (tidak langsung mengganti password)
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        try {
            Password::sendResetLink($request->only('email'));
        } catch (Throwable $e) {
            report($e);
        }

        // pesan sama untuk email terdaftar maupun tidak
        return back()->with('success', 'Jika email terdaftar, link reset password sudah dikirim.');
    }

    public function showResetForm(Request $request, string $token)
    {
        return view('Guest.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->password = $password;   // di-hash otomatis oleh casts()
                $user->setRememberToken(Str::random(60));
                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()
                ->withErrors(['email' => 'Link reset tidak valid atau sudah kedaluwarsa.'])
                ->onlyInput('email');
        }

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
