<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Akun;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthPasswordController extends Controller
{
    // Tampilkan form lupa password
    public function showForgotForm()
    {
        return view('auth.lupa-password');
    }

    // Ubah password langsung secara mandiri (tanpa kirim link/token)
    public function updatePasswordDirect(Request $request)
    {
        $request->validate([
            'login'    => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'login.required'     => 'Email atau username wajib diisi.',
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $loginInput = trim($request->input('login'));

        $akun = Akun::where('email', $loginInput)
            ->orWhere('username', $loginInput)
            ->first();

        if (!$akun) {
            return back()
                ->withInput($request->only('login'))
                ->with('error', 'Akun dengan email atau username tersebut tidak ditemukan.');
        }

        $akun->update([
            'password' => Hash::make($request->input('password')),
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Password berhasil diperbarui! Silakan masuk.');
    }

    // Kirim link reset password ke email
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:akun,email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.exists'   => 'Email tersebut belum terdaftar di PNL Fest.',
        ]);

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token'      => Hash::make($token),
                'created_at' => Carbon::now(),
            ]
        );

        $resetUrl = route('password.reset', ['token' => $token]) . '?email=' . urlencode($request->email);

        Mail::raw(
            "Halo,\n\nKlik tautan berikut untuk mereset password akun PNL Fest kamu:\n{$resetUrl}\n\nTautan berlaku selama 60 menit.",
            function ($message) use ($request) {
                $message->to($request->email)->subject('Reset Password - PNL Fest');
            }
        );

        return back()->with('status', 'Link reset password telah dikirim ke email kamu.');
    }

    // Tampilkan form reset password baru
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    // Simpan password baru ke tabel akun (alur token)
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email|exists:akun,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record || !Hash::check($request->token, $record->token)) {
            return back()->withErrors(['email' => 'Token reset password tidak valid.']);
        }

        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => 'Token sudah kedaluwarsa. Silakan minta link baru.']);
        }

        $akun = Akun::where('email', $request->email)->first();
        $akun->password = Hash::make($request->password);
        $akun->save();

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Password berhasil diperbarui! Silakan masuk.');
    }
}