<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Laravel\Socialite\Facades\Socialite;


class AuthController extends Controller
{
    public function showLogin () {
        return view('auth.login');
    }

    public function login (Request $request){
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        $key = $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'email' => "Terlalu banyak percobaan login, coba lagi dalam {$seconds} detik.",
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::clear($key);
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }
        RateLimiter::hit($key, 60);
        return back()->withErrors([
            'email' => 'Email atau password salah.',
    ])->onlyInput('email');
    }

    public function register (Request $request){
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'name' => ['required', 'string', 'max:255'],
            'terms' => ['accepted']
        ],
        [
        'terms.accepted' => 'Anda wajib menyetujui syarat dan ketentuan.',
    ]);

        $user = User::create([
            'email' => $credentials['email'],
            'password' => Hash::make($credentials['password']),
            'name' => $credentials['name'],
        ]);
        Auth::login($user);
        event(new Registered($user));
        return redirect()->route('verification.notice');
    }

    public function logout (Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function redirectGoogle(){
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle(){
        $googleUser = Socialite::driver('google')->user();
        if (!($googleUser->user['email_verified'] ?? false)){
            return redirect('/login')->withErrors(['email' => 'Email belum terverifikasi!']);
        }
        $user = User::where('google_id', $googleUser->id)->first();
        if (!$user){
            $user = User::where('email', $googleUser->email)->first();
            if($user){
                if($user->google_id !== null){
                    return redirect('/login')->withErrors(['email' => 'Akun sudah terhubung ke email lain.']);
                }
                $user->google_id = $googleUser->id;
                $user->email_verified_at = now();
                $user->save();
            } else {
                $user = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'password' => Hash::make(Str::random(40)),
                ]);
            }
        }
        event(new Registered($user));
        Auth::login($user, true);
        request()->session()->regenerate();
        return redirect('/dashboard');
    }

}
