<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Akun;
use App\Models\Peserta;
use App\Models\Panitia;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
  use App\Http\Controllers\Auth\AuthPasswordController;

class AuthController extends Controller
{
    /**
     * Helper privat untuk menentukan rute tujuan setelah login/register sesuai role.
     */
    private function redirectByRole($user, string $message = 'Berhasil masuk!')
    {
        $rawRole = $user->role->nama_role ?? (is_string($user->role) ? $user->role : 'peserta');
        $roleName = strtolower(trim((string) $rawRole));

        // Tentukan rute fallback terbaik berdasarkan role
        $targetRoute = match ($roleName) {
            'admin'   => route('admin.event.pending'),
            'panitia' => route('panitia.dashboard'),
            default   => route('peserta.dashboard'),
        };

        // intended() mengarahkan ke halaman yang ingin dibuka sebelum login,
        // namun jika halaman tersebut memicu mismatch role/403, fallback ke targetRoute.
        return redirect()->intended($targetRoute)->with('success', $message);
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Cek apakah data login valid
        if (Auth::attempt($data)) {
            $request->session()->regenerate();
            
            // Pengalihan dinamis sesuai role user yang login
            return $this->redirectByRole(Auth::user(), 'Berhasil masuk!');
        }

        // Kalau gagal
        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with('success', 'Berhasil keluar.');
    }

    public function showRegisterRole()
    {
        return view('auth.pilih-role-daftar');
    }

    public function showRegister(Request $request)
    {
        $role = $request->query('role', 'peserta'); 
        return view('auth.register', compact('role'));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nim'          => ['required', 'string', 'max:20'],
            'prodi'        => ['required', 'string', 'max:255'],
            'kelas'        => ['nullable', 'string', 'max:20'],
            'no_hp'        => ['nullable', 'string', 'max:20'],
            'jenis_kelamin'=> ['nullable', 'in:Laki-laki,Perempuan'],
            'username'     => ['required', 'string', 'max:255', 'unique:akun,username'],
            'email'        => ['required', 'email', 'unique:akun,email'],
            'password'     => ['required', 'min:8', 'confirmed'],
            'role'         => ['required', 'string', 'in:peserta,panitia'],
        ]);

        // Simpan data menggunakan Transaction agar aman di Database
        $akun = DB::transaction(function () use ($data) {
            $roleId = Role::where('nama_role', $data['role'])->value('id_role');

            $akun = Akun::create([
                'id_role'  => $roleId,
                'username' => $data['username'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

           if ($data['role'] === 'panitia') {
    Panitia::create([
        'id_akun'       => $akun->id_akun,
        'id_event'      => null,
        'nama_ketua'    => $data['nama_ketua'] ?? $data['nama_lengkap'] ?? $data['username'],
        'nama_instansi' => $data['nama_instansi'] ?? $data['nama_lengkap'] ?? $data['username'],
        'no_hp'         => $data['no_hp'] ?? '-',
    ]);
}else {
                Peserta::create([
                    'id_akun'       => $akun->id_akun,
                    'nama_lengkap'  => $data['nama_lengkap'],
                    'nim'           => $data['nim'],
                    'prodi'         => $data['prodi'],
                    'kelas'         => $data['kelas'] ?? null,
                    'no_hp'         => $data['no_hp'] ?? null,
                    'jenis_kelamin' => $data['jenis_kelamin'] ?? null,
                ]);
            }

            return $akun;
        });

        Auth::login($akun);
        $request->session()->regenerate();

        // Pengalihan dinamis setelah pendaftaran
        return $this->redirectByRole($akun, 'Berhasil mendaftar!');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $akun = Akun::where('email', $googleUser->getEmail())->first();

            if (!$akun) {
                $akun = DB::transaction(function () use ($googleUser) {
                    $newAkun = Akun::create([
                        'id_role'  => Role::where('nama_role', 'peserta')->value('id_role'),
                        'username' => Str::slug($googleUser->getName()) . '-' . rand(100, 999),
                        'email'    => $googleUser->getEmail(),
                        'password' => Hash::make(Str::random(16)),
                    ]);

                    Peserta::create([
                        'id_akun'       => $newAkun->id_akun,
                        'nama_lengkap'  => $googleUser->getName(),
                        'nim'           => 'PNL-' . rand(100000, 999999),
                        'prodi'         => 'Umum',
                        'no_hp'         => '-',
                        'jenis_kelamin' => 'Perempuan',
                    ]);

                    return $newAkun;
                });
            }

            Auth::login($akun);

            // Pengalihan dinamis setelah login Google
            return $this->redirectByRole($akun, 'Berhasil masuk dengan Google!');
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Gagal login dengan Google, silakan coba lagi.');
        }
    }

    public function index()
    {
        $events = \App\Models\Event::all();
        return view('jelajahi', compact('events'));
    }



}