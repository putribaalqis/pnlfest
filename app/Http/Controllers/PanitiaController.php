<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use App\Models\Kategori;
use App\Models\Event;
use App\Models\Panitia;

class PanitiaController extends Controller
{
    private function resolvePanitia($rawPanitia): ?Model
    {
        if ($rawPanitia instanceof Collection) {
            return $rawPanitia->first();
        }

        return $rawPanitia instanceof Model ? $rawPanitia : null;
    }

    private function findPanitiaByUser($user): ?Panitia
    {
        if (!$user) {
            return null;
        }

        $panitia = $this->resolvePanitia($user->panitia);
        if ($panitia instanceof Panitia) {
            return $panitia;
        }

        if (Schema::hasTable('panitia') && Schema::hasColumn('panitia', 'id_akun')) {
            return Panitia::where('id_akun', $user->getKey())->first();
        }

        return null;
    }

    private function findOwnedApprovedEvent(int|string $id): Event
    {
        $panitia = $this->findPanitiaByUser(Auth::user());
        abort_unless($panitia !== null, 403);

        $query = Event::query()->where('status', 'disetujui');

        if (Schema::hasColumn('event', 'id_panitia')) {
            $query->where('id_panitia', $panitia->getKey());
        }

        return $query->findOrFail($id);
    }

    // 0. Menampilkan halaman Dashboard / Profil Panitia
    public function dashboard()
    {
        $user = Auth::user();
        $panitia = $this->findPanitiaByUser($user);

        $hasIdPanitia = Schema::hasColumn('event', 'id_panitia') && $panitia !== null;

        $baseQuery = Event::with(['kategori', 'cabangLombas'])
            ->when($hasIdPanitia, function ($query) use ($panitia) {
                $query->where('id_panitia', $panitia->getKey());
            });

        $jumlahEvent = (clone $baseQuery)->count();

        $eventPending = (clone $baseQuery)
            ->where('status', 'pending')
            ->latest()
            ->get();

        $approvedEvents = (clone $baseQuery)
            ->where('status', 'disetujui')
            ->latest()
            ->get();

        return view('panitia.dashboard', compact(
            'user',
            'panitia',
            'jumlahEvent',
            'eventPending',
            'approvedEvents'
        ));
    }

    // 1. Menampilkan halaman form buat event
    public function createEvent()
    {
        $kategoris = Kategori::all();
        return view('panitia.event.buat-event', compact('kategoris'));
    }

    // 2. Menyimpan data event yang di-submit panitia (status pending)
    public function storeEvent(Request $request)
    {
        $request->validate([
            'nama_event'    => 'required|string|max:255',
            'id_kategori'   => 'required',
            'tanggal_mulai' => 'required|date',
            'lokasi'        => 'required|string',
            'deskripsi'     => 'required|string',
            'poster'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $panitia = $this->findPanitiaByUser(Auth::user());

        $event = new Event();
        if ($panitia !== null && Schema::hasColumn('event', 'id_panitia')) {
            $event->id_panitia = $panitia->getKey();
        }
        $event->nama_event    = $request->nama_event;
        $event->id_kategori   = $request->id_kategori;
        $event->tanggal_mulai = $request->tanggal_mulai;
        $event->lokasi        = $request->lokasi;
        $event->deskripsi     = $request->deskripsi;
        $event->status        = 'pending';

        if ($request->hasFile('poster')) {
            $event->poster = $request->file('poster')->store('posters', 'public');
        }

        $event->save();

        return redirect()->route('beranda')->with('success', 'Event berhasil diajukan dan menunggu verifikasi Admin Pusat!');
    }

    // 3. Menampilkan halaman edit event yang sudah disetujui
    public function editEvent($id)
    {
        $event = $this->findOwnedApprovedEvent($id);
        $kategoris = Kategori::all();

        return view('panitia.event.edit', compact('event', 'kategoris'));
    }

    // 4. Menyimpan perubahan event yang sudah disetujui
    public function updateEvent(Request $request, $id)
    {
        $event = $this->findOwnedApprovedEvent($id);

        $rules = [
            'nama_event'    => 'required|string|max:255',
            'id_kategori'   => 'required',
            'tanggal_mulai' => 'required|date',
            'lokasi'        => 'required|string|max:255',
            'deskripsi'     => 'required|string',
            'poster'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];

        if (Schema::hasColumn('event', 'tanggal_selesai')) {
            $rules['tanggal_selesai'] = 'nullable|date|after_or_equal:tanggal_mulai';
        }

        if (Schema::hasColumn('event', 'waktu')) {
            $rules['waktu'] = 'nullable|string|max:100';
        }

        $validated = $request->validate($rules);

        $event->nama_event    = $validated['nama_event'];
        $event->id_kategori   = $validated['id_kategori'];
        $event->tanggal_mulai = $validated['tanggal_mulai'];
        $event->lokasi        = $validated['lokasi'];
        $event->deskripsi     = $validated['deskripsi'];

        if (Schema::hasColumn('event', 'tanggal_selesai') && array_key_exists('tanggal_selesai', $validated)) {
            $event->tanggal_selesai = $validated['tanggal_selesai'];
        }

        if (Schema::hasColumn('event', 'waktu') && array_key_exists('waktu', $validated)) {
            $event->waktu = $validated['waktu'];
        }

        if ($request->hasFile('poster')) {
            if (!empty($event->poster) && Storage::disk('public')->exists($event->poster)) {
                Storage::disk('public')->delete($event->poster);
            }
            $event->poster = $request->file('poster')->store('posters', 'public');
        }

        $event->save();

        return redirect()->route('panitia.dashboard')
            ->with('success', 'Event yang disetujui berhasil diperbarui!');
    }

    // 5. Update Profil Instansi Panitia
    public function updateProfil(Request $request)
    {
        $request->validate([
            'nama_instansi' => 'required|string|max:255',
            'nama_ketua'    => 'nullable|string|max:255',
            'username'      => 'nullable|string|max:255',
            'no_hp'         => 'nullable|string|max:30',
            'instagram'     => 'nullable|string|max:100',
            'tiktok'        => 'nullable|string|max:100',
            'logo'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        /** @var \App\Models\Akun $user */
        $user = Auth::user();

        if ($request->filled('username')) {
            $user->username = $request->username;
            $user->save();
        }

        $panitia = $this->findPanitiaByUser($user);
        if (!$panitia) {
            $panitia = new Panitia();
            if (Schema::hasColumn('panitia', 'id_akun')) {
                $panitia->id_akun = $user->getKey();
            }
        }

        if ($request->hasFile('logo')) {
            if (!empty($panitia->logo) && Storage::disk('public')->exists($panitia->logo)) {
                Storage::disk('public')->delete($panitia->logo);
            }
            $panitia->logo = $request->file('logo')->store('panitia/logo', 'public');
        }

        $panitia->nama_instansi = $request->nama_instansi;
        $panitia->nama_ketua    = $request->nama_ketua;
        $panitia->no_hp         = $request->no_hp;
        $panitia->instagram     = $request->instagram;
        $panitia->tiktok        = $request->tiktok;
        $panitia->save();

        return back()->with('success', 'Profil instansi berhasil diperbarui!');
    }
}