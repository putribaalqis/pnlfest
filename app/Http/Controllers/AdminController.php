<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    // Menampilkan semua event (bisa difilter ?status=pending|disetujui|ditolak)
    public function daftarPending(Request $request)
    {
        $statusFilter = $request->query('status', 'semua');

        $query = Event::with(['kategori', 'cabangLombas', 'panitia', 'penyelenggara']);

        if (Schema::hasColumn('event', 'status') && in_array($statusFilter, ['pending', 'disetujui', 'ditolak'], true)) {
            $query->where('status', $statusFilter);
        }

        $semuaEvent = (clone $query)
            ->when(Schema::hasColumn('event', 'status') && !in_array($statusFilter, ['pending', 'disetujui', 'ditolak'], true), function ($q) {
                return $q;
            })
            ->latest()
            ->get();

        // Jika tidak ada filter status tertentu, ambil seluruh event
        if (!in_array($statusFilter, ['pending', 'disetujui', 'ditolak'], true)) {
            $semuaEvent = Event::with(['kategori', 'cabangLombas', 'panitia', 'penyelenggara'])
                ->latest()
                ->get();
        }

        $eventsPending = Schema::hasColumn('event', 'status')
            ? Event::with(['kategori', 'cabangLombas', 'panitia', 'penyelenggara'])
                ->where('status', 'pending')
                ->latest()
                ->get()
            : $semuaEvent;

        $counts = [
            'semua'     => Event::count(),
            'pending'   => Schema::hasColumn('event', 'status') ? Event::where('status', 'pending')->count() : Event::count(),
            'disetujui' => Schema::hasColumn('event', 'status') ? Event::where('status', 'disetujui')->count() : 0,
            'ditolak'   => Schema::hasColumn('event', 'status') ? Event::where('status', 'ditolak')->count() : 0,
        ];

        return view('admin.verifikasi-event', compact(
            'semuaEvent',
            'eventsPending',
            'statusFilter',
            'counts'
        ));
    }

    // Menyetujui event -> status menjadi 'disetujui' agar tampil di Beranda & Jelajahi
    public function verifikasiEvent(int|string $id)
    {
        $event = Event::findOrFail($id);

        if (Schema::hasColumn('event', 'status')) {
            $event->status = 'disetujui';
            $event->save();
        }

        return back()->with('success', 'Event "' . $event->nama_event . '" berhasil disetujui dan sudah tampil ke publik!');
    }

    // Menolak event -> status menjadi 'ditolak'
    public function tolakEvent(int|string $id)
    {
        $event = Event::findOrFail($id);

        if (Schema::hasColumn('event', 'status')) {
            $event->status = 'ditolak';
            $event->save();
        }

        return back()->with('success', 'Event "' . $event->nama_event . '" telah ditolak.');
    }
}