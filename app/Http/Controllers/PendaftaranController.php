<?php

namespace App\Http\Controllers;

use App\Models\CabangLomba;
use App\Models\Event;
use App\Models\Pendaftaran;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;

class PendaftaranController extends Controller
{
    public function create(Request $request, int|string $id)
    {
        if (!Event::whereKey($id)->exists() && Schema::hasTable('cabang_lomba')) {
            $cabang = CabangLomba::where('id_cabang', $id)->first() ?? CabangLomba::find($id);
            if ($cabang && !empty($cabang->id_event)) {
                if (!$request->query('cabang')) {
                    $request->query->set('cabang', $cabang->id_cabang ?? $cabang->getKey());
                }
                return $this->showForm($request, $cabang->id_event);
            }
        }

        return $this->showForm($request, $id);
    }

    public function showForm(Request $request, int|string $id_event)
    {
        $event = Event::with(['kategori', 'cabangLomba'])->findOrFail($id_event);
        $selectedCabangId = $request->query('cabang');
        $user = Auth::user();
        $peserta = $user->peserta ?? (Schema::hasTable('peserta') && Schema::hasColumn('peserta', 'id_akun')
            ? Peserta::where('id_akun', $user?->id_akun ?? $user?->id)->first()
            : null);

        if ($peserta && $selectedCabangId) {
            $sudahDaftar = Pendaftaran::where('id_peserta', $peserta->id_peserta)
                ->where('id_cabang', $selectedCabangId)
                ->exists();

            if ($sudahDaftar) {
                return redirect()->route('pendaftaran.riwayat')
                    ->with('error', 'Kamu sudah terdaftar pada cabang lomba ini!');
            }
        }

        $cabangList = $event->cabangLomba ?? ($event->cabangLombas ?? collect());
        $formConfigs = [];
        foreach ($cabangList as $cab) {
            $cabId = $cab->id_cabang ?? $cab->getKey();
            $path = "form_cabang/{$cabId}.json";
            if (Storage::disk('local')->exists($path)) {
                $decoded = json_decode(Storage::disk('local')->get($path), true);
                if (is_array($decoded)) {
                    $formConfigs[$cabId] = $decoded;
                }
            }
        }

        $viewName = View::exists('peserta.pendaftaran.form')
            ? 'peserta.pendaftaran.form'
            : 'pendaftaran.daftar-cabang';

        return view($viewName, compact('event', 'peserta', 'selectedCabangId', 'formConfigs'));
    }

    public function store(Request $request, int|string $id_event)
    {
        $event = Event::with('cabangLomba')->findOrFail($id_event);
        $user = Auth::user();

        $request->validate([
            'id_cabang'     => 'required|exists:cabang_lomba,id_cabang',
            'nama_lengkap'  => 'required|string|max:255',
            'nim'           => 'nullable|string|max:50',
            'prodi'         => 'required|string|max:255',
            'kelas'         => 'nullable|string|max:50',
            'no_hp'         => 'required|string|max:20',
            'jenis_kelamin' => 'nullable|string|max:30',
            'keterangan'    => 'nullable|string|max:500',
        ]);

        $cabang = CabangLomba::where('id_cabang', $request->id_cabang)->first();
        $statusCabang = strtolower((string) ($cabang?->status ?? ($cabang?->status_pendaftaran ?? 'buka')));
        if ($statusCabang === 'tutup') {
            return back()->withInput()->with('error', 'Pendaftaran untuk cabang lomba ini sedang ditutup.');
        }

        $akunId = $user->id_akun ?? $user->id;
        $peserta = Peserta::firstOrCreate(
            ['id_akun' => $akunId],
            [
                'nama_lengkap' => $request->nama_lengkap,
                'no_hp'        => $request->no_hp,
                'prodi'        => $request->prodi,
            ]
        );

        $pesertaUpdate = [
            'nama_lengkap' => $request->nama_lengkap,
            'no_hp'        => $request->no_hp,
            'prodi'        => $request->prodi,
        ];
        if ($request->filled('nim') && Schema::hasColumn('peserta', 'nim')) {
            $pesertaUpdate['nim'] = $request->nim;
        }
        if ($request->filled('kelas') && Schema::hasColumn('peserta', 'kelas')) {
            $pesertaUpdate['kelas'] = $request->kelas;
        }
        if ($request->filled('jenis_kelamin') && Schema::hasColumn('peserta', 'jenis_kelamin')) {
            $pesertaUpdate['jenis_kelamin'] = $request->jenis_kelamin;
        }
        $peserta->update($pesertaUpdate);

        $sudahDaftar = Pendaftaran::where('id_peserta', $peserta->id_peserta)
            ->where('id_cabang', $request->id_cabang)
            ->exists();

        if ($sudahDaftar) {
            return redirect()->route('pendaftaran.riwayat')
                ->with('error', 'Kamu sudah terdaftar pada cabang lomba ini!');
        }

        $pendaftaranData = [
            'id_peserta'         => $peserta->id_peserta,
            'id_cabang'          => $request->id_cabang,
            'tanggal_daftar'     => now()->toDateString(),
            'status_pendaftaran' => 'menunggu',
            'keterangan'         => $request->keterangan,
        ];

        $pendaftaranTable = (new Pendaftaran())->getTable();
        if (Schema::hasColumn($pendaftaranTable, 'id_event')) {
            $pendaftaranData['id_event'] = $event->id_event ?? $event->getKey();
        }
        if (Schema::hasColumn($pendaftaranTable, 'status') && !Schema::hasColumn($pendaftaranTable, 'status_pendaftaran')) {
            unset($pendaftaranData['status_pendaftaran']);
            $pendaftaranData['status'] = 'menunggu';
        }

        Pendaftaran::create($pendaftaranData);

        return redirect()->route('pendaftaran.riwayat')
            ->with('success', 'Pendaftaran berhasil dikirim!');
    }

    public function riwayat()
    {
        $user = Auth::user();
        $peserta = $user->peserta ?? (Schema::hasTable('peserta') && Schema::hasColumn('peserta', 'id_akun')
            ? Peserta::where('id_akun', $user?->id_akun ?? $user?->id)->first()
            : null);

        $pendaftarans = collect();
        if ($peserta) {
            $pendaftarans = Pendaftaran::with(['cabangLomba.event'])
                ->where('id_peserta', $peserta->id_peserta)
                ->orderByDesc('id_pendaftaran')
                ->get();
        }

        return view('peserta.pendaftaran.riwayat', compact('pendaftarans'));
    }
}