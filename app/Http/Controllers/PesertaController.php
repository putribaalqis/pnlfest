<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

class PesertaController extends Controller
{
    public function dashboard()
    {
        /** @var \App\Models\Akun|null $user */
        $user = Auth::user();
        $peserta = null;

        if ($user) {
            $peserta = $user->peserta ?? null;

            if (!$peserta && Schema::hasTable('peserta') && Schema::hasColumn('peserta', 'id_akun')) {
                $peserta = Peserta::where('id_akun', $user->getKey())->first();
            }
        }

        $pendaftarans = collect();
        if ($peserta && Schema::hasTable('pendaftaran')) {
            $pesertaKey = $peserta->id_peserta ?? $peserta->getKey();
            $query = Pendaftaran::query();

            if (Schema::hasColumn('pendaftaran', 'id_peserta') && $pesertaKey) {
                $query->where('id_peserta', $pesertaKey);
            } elseif ($user && Schema::hasColumn('pendaftaran', 'id_akun')) {
                $query->where('id_akun', $user->getKey());
            }

            $pendaftarans = $query->latest()->get();
        }

        $viewName = View::exists('peserta.dashboard') ? 'peserta.dashboard' : 'beranda';

        return view($viewName, compact('user', 'peserta', 'pendaftarans'));
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'no_hp'        => 'nullable|string|max:20',
            'prodi'        => 'required|string|max:255',
        ]);

        /** @var \App\Models\Akun|null $user */
        $user = Auth::user();
        abort_unless($user !== null, 403);

        $peserta = $user->peserta ?? null;
        if (!$peserta && Schema::hasTable('peserta') && Schema::hasColumn('peserta', 'id_akun')) {
            $peserta = Peserta::firstOrNew(['id_akun' => $user->getKey()]);
        }

        if ($peserta) {
            if (Schema::hasColumn($peserta->getTable(), 'nama_lengkap')) {
                $peserta->nama_lengkap = $request->nama_lengkap;
            } elseif (Schema::hasColumn($peserta->getTable(), 'nama_peserta')) {
                $peserta->nama_peserta = $request->nama_lengkap;
            }

            if (Schema::hasColumn($peserta->getTable(), 'no_hp')) {
                $peserta->no_hp = $request->no_hp;
            }

            if (Schema::hasColumn($peserta->getTable(), 'prodi')) {
                $peserta->prodi = $request->prodi;
            }

            $peserta->save();
        }

        return redirect()
            ->route('peserta.dashboard')
            ->with('success', 'Profil peserta berhasil diperbarui.');
    }
}