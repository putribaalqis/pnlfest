<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Akun;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $akun = Akun::where('google_id', $googleUser->getId())
                ->orWhere('email', $googleUser->getEmail())
                ->first();

            if (!$akun) {
                $baseUsername = Str::slug($googleUser->getName() ?? explode('@', $googleUser->getEmail())[0]);

                $akun = Akun::create([
                    'username'  => ($baseUsername ?: 'peserta') . rand(100, 999),
                    'email'     => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'password'  => Hash::make(Str::random(24)),
                    'id_role'   => 3, // Sesuaikan dengan id_role peserta di tabel role kamu
                ]);
            } elseif (!$akun->google_id) {
                $akun->google_id = $googleUser->getId();
                $akun->save();
            }

            Auth::login($akun);
            request()->session()->regenerate();

            return redirect()->route('beranda')->with('success', 'Berhasil masuk dengan akun Google!');
        } catch (\Throwable $e) {
            return redirect()->route('login')->withErrors(['email' => 'Gagal login dengan Google. Silakan coba lagi.']);
        }
    }
}