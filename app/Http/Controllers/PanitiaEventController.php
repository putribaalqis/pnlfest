<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Event;
use App\Models\CabangLomba;
use App\Models\Kategori;

class PanitiaEventController extends Controller
{
    public function create()
    {
        $kategoris = Kategori::all();
        return view('panitia.event.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori'            => 'required',
            'nama_event'             => 'required|string|max:255',
            'deskripsi'              => 'required|string',
            'poster'                 => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'juknis'                 => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'tanggal_mulai'          => 'required|date',
            'tanggal_selesai'        => 'required|date|after_or_equal:tanggal_mulai',
            'lokasi'                 => 'required|string|max:255',
            'waktu'                  => 'required|string|max:100',
            'status'                 => 'nullable|string|max:50',
            'cabang'                 => 'nullable|array',
            'cabang.*.nama_cabang'  => 'required_with:cabang|string|max:255',
            'cabang.*.deskripsi'    => 'nullable|string',
            'cabang.*.kuota'        => 'nullable|integer|min:1',
            'cabang.*.batas_daftar' => 'nullable|date',
        ]);

        DB::transaction(function () use ($request) {
            $posterPath = $request->hasFile('poster')
                ? $request->file('poster')->store('posters', 'public')
                : null;

            $juknisPath = $request->hasFile('juknis')
                ? $request->file('juknis')->store('juknis', 'public')
                : null;

            $event = Event::create([
                'id_kategori'     => $request->id_kategori,
                'nama_event'      => $request->nama_event,
                'deskripsi'       => $request->deskripsi,
                'poster'          => $posterPath,
                'juknis'          => $juknisPath,
                'tanggal_mulai'   => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
                'lokasi'          => $request->lokasi,
                'waktu'           => $request->waktu,
                'status'          => $request->status ?? 'aktif',
            ]);

            if ($request->filled('cabang')) {
                foreach ($request->cabang as $item) {
                    if (!empty($item['nama_cabang'])) {
                        CabangLomba::create([
                            'id_event'     => $event->id_event,
                            'nama_cabang'  => $item['nama_cabang'],
                            'deskripsi'    => $item['deskripsi'] ?? null,
                            'kuota'        => $item['kuota'] ?? 50,
                            'batas_daftar' => $item['batas_daftar'] ?? $request->tanggal_mulai,
                            'status'       => 'buka',
                        ]);
                    }
                }
            }
        });

        return redirect()->route('panitia.dashboard')
            ->with('success', 'Event dan cabang lomba berhasil disimpan!');
    }
}