<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifikasiController extends Controller
{
    private function query()
    {
        $query = Pendaftaran::with('peserta', 'cabangLomba.event');
        
        /** @var \App\Models\Akun $akun */
        $akun = Auth::user();

        if ($akun->role->nama_role === 'panitia') {
            $idEvent = $akun->panitia()->pluck('id_event');
            $query->whereHas('cabangLomba', fn ($c) => $c->whereIn('id_event', $idEvent));
        }

        return $query;
    }

    public function index(Request $request)
    {
        $pendaftaran = $this->query()
            ->when($request->status, fn ($q, $s) => $q->where('status_pendaftaran', $s))
            ->latest()
            ->get();

        return view('verifikasi.index', compact('pendaftaran'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'status_pendaftaran' => ['required', 'in:menunggu,diterima,ditolak'],
        ]);

        $this->query()->findOrFail($id)->update($data);

        return back()->with('sukses', 'Status pendaftaran diperbarui.');
    }
}