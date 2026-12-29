<?php

namespace App\Http\Controllers;

use App\Models\CabangLomba;
use App\Models\Event;
use App\Models\Kategori;
use App\Models\Panitia;
use App\Models\Pendaftaran;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class EventController extends Controller
{
    private function getCurrentPanitia(): ?Panitia
    {
        /** @var \App\Models\Akun|null $user */
        $user = Auth::user();
        if (!$user) {
            return null;
        }

        if (isset($user->panitia)) {
            $rawPanitia = $user->panitia;
            if ($rawPanitia instanceof Collection) {
                $first = $rawPanitia->first();
                if ($first instanceof Panitia) {
                    return $first;
                }
            } elseif ($rawPanitia instanceof Panitia) {
                return $rawPanitia;
            }
        }

        if (Schema::hasTable('panitia') && Schema::hasColumn('panitia', 'id_akun')) {
            return Panitia::where('id_akun', Auth::id())->first();
        }

        return null;
    }

    private function canManageCabangForm(): bool
    {
        /** @var \App\Models\Akun|null $user */
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        if ($this->getCurrentPanitia() !== null) {
            return true;
        }

        $roleName = strtolower((string) ($user->role->nama_role ?? $user->role ?? ''));
        $roleId = (int) ($user->id_role ?? $user->role_id ?? 0);

        return in_array($roleName, ['panitia', 'admin'], true) || in_array($roleId, [1, 2], true);
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('panitia.buat-event', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_event'      => 'required|string|max:255',
            'id_kategori'     => 'required',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date',
            'lokasi'          => 'required|string',
            'waktu'           => 'nullable|string',
            'deskripsi'       => 'required',
            'poster'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'juknis'          => 'nullable|mimes:pdf,doc,docx|max:5120',
        ]);

        $posterPath = null;
        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('posters', 'public');
        }

        $juknisPath = null;
        if ($request->hasFile('juknis')) {
            $juknisPath = $request->file('juknis')->store('juknis', 'public');
        }

        $panitia = $this->getCurrentPanitia();

        $event = Event::create([
            'id_panitia'      => $panitia?->id_panitia ?? $panitia?->getKey(),
            'nama_event'      => $request->nama_event,
            'id_kategori'     => $request->id_kategori,
            'tanggal_mulai'   => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai ?? null,
            'lokasi'          => $request->lokasi,
            'waktu'           => $request->waktu ?? null,
            'deskripsi'       => $request->deskripsi,
            'poster'          => $posterPath,
            'juknis'          => $juknisPath,
            'status'          => 'pending',
        ]);

        if ($request->has('has_cabang') && $request->has('nama_cabang')) {
            foreach ($request->nama_cabang as $namaCabang) {
                if (!empty(trim($namaCabang))) {
                    CabangLomba::create([
                        'id_event'    => $event->getKey(),
                        'nama_cabang' => trim($namaCabang),
                        'tanggal'     => $request->tanggal_mulai,
                        'lokasi'      => $request->lokasi,
                    ]);
                }
            }
        }

        return redirect()
            ->route('beranda')
            ->with('success', 'Event berhasil diajukan dan menunggu persetujuan admin!');
    }

    public function show(int|string $id)
    {
        $event = Event::with(['kategori', 'cabangLombas', 'panitia'])->findOrFail($id);
        $cabangLomba = $event->cabangLombas;
        $cabangIds = $cabangLomba->pluck('id_cabang');
        $sudahTerdaftarCabang = collect();

        if (Auth::check() && Schema::hasTable('peserta') && Schema::hasColumn('peserta', 'id_akun')) {
            $peserta = Peserta::where('id_akun', Auth::id())->first();
            if ($peserta && $cabangIds->isNotEmpty() && Schema::hasTable('pendaftaran')) {
                $pesertaKey = $peserta->id_peserta ?? $peserta->getKey();
                $sudahTerdaftarCabang = Pendaftaran::where('id_peserta', $pesertaKey)
                    ->whereIn('id_cabang', $cabangIds)
                    ->pluck('id_cabang');
            }
        }

        return view('event.show', compact('event', 'cabangLomba', 'sudahTerdaftarCabang'));
    }

    public function index(Request $request)
    {
        $query = Event::with('kategori')
            ->when(Schema::hasColumn('event', 'status'), function ($q) {
                $q->where('status', 'disetujui');
            });

        if ($request->filled('cari')) {
            $query->where('nama_event', 'like', '%' . trim((string) $request->cari) . '%');
        }

        if ($request->filled('kategori')) {
            $kategoriInput = trim((string) $request->kategori);
            $bersih = str_replace('-', ' ', $kategoriInput);

            $query->whereHas('kategori', function ($q) use ($kategoriInput, $bersih) {
                $q->where('nama_kategori', 'like', '%' . $bersih . '%');

                if (Schema::hasColumn('kategori', 'slug')) {
                    $q->orWhere('slug', $kategoriInput)
                      ->orWhere('slug', Str::slug($bersih));
                }
            });
        }

        match ($request->input('urutkan')) {
            'terlama'  => $query->oldest(),
            'nama_asc' => $query->orderBy('nama_event', 'asc'),
            default    => $query->latest(),
        };

        $events = $query->get();

        return view('jelajahi', compact('events'));
    }

    public function edit(int|string $id)
    {
        $panitia = $this->getCurrentPanitia();
        abort_unless($panitia !== null, 403);

        $event = Event::where('id_panitia', $panitia->id_panitia ?? $panitia->getKey())
            ->where('status', 'disetujui')
            ->findOrFail($id);

        $kategoris = Kategori::all();
        $viewName = View::exists('panitia.edit-event') ? 'panitia.edit-event' : 'panitia.event.edit';

        return view($viewName, compact('event', 'kategoris'));
    }

    public function update(Request $request, int|string $id)
    {
        $panitia = $this->getCurrentPanitia();
        abort_unless($panitia !== null, 403);

        $event = Event::where('id_panitia', $panitia->id_panitia ?? $panitia->getKey())
            ->where('status', 'disetujui')
            ->findOrFail($id);

        $validated = $request->validate([
            'nama_event'      => ['required', 'string', 'max:255'],
            'id_kategori'     => ['required'],
            'tanggal_mulai'   => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'waktu'           => ['nullable', 'string', 'max:100'],
            'lokasi'          => ['required', 'string', 'max:255'],
            'deskripsi'       => ['required', 'string'],
            'poster'          => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('poster')) {
            if (!empty($event->poster) && Storage::disk('public')->exists($event->poster)) {
                Storage::disk('public')->delete($event->poster);
            }
            $validated['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $validated['status'] = 'disetujui';

        $event->update($validated);

        return redirect()->route('panitia.dashboard')
            ->with('success', 'Event yang disetujui berhasil diperbarui.');
    }

    public function editCabangForm(int|string $id)
    {
        abort_unless($this->canManageCabangForm(), 403);

        $cabang = CabangLomba::with('event')->findOrFail($id);
        $event = $cabang->event;

        $formConfig = [];
        $configPath = "form_cabang/{$id}.json";
        if (Storage::disk('local')->exists($configPath)) {
            $decoded = json_decode(Storage::disk('local')->get($configPath), true);
            if (is_array($decoded)) {
                $formConfig = $decoded;
            }
        }

        return view('panitia.form-pendaftaran-cabang', compact('event', 'cabang', 'formConfig'));
    }

    public function updateCabangForm(Request $request, int|string $id)
    {
        abort_unless($this->canManageCabangForm(), 403);

        $cabang = CabangLomba::findOrFail($id);

        $validated = $request->validate([
            'status_pendaftaran' => ['nullable', 'in:buka,tutup'],
            'kuota'              => ['nullable', 'integer', 'min:0'],
            'fields'             => ['nullable', 'array'],
            'custom_fields'      => ['nullable', 'array'],
        ]);

        $cabangData = [];
        if (!empty($validated['status_pendaftaran']) && Schema::hasColumn($cabang->getTable(), 'status_pendaftaran')) {
            $cabangData['status_pendaftaran'] = $validated['status_pendaftaran'];
        }
        if (array_key_exists('kuota', $validated) && Schema::hasColumn($cabang->getTable(), 'kuota')) {
            $cabangData['kuota'] = $validated['kuota'];
        }
        if (!empty($cabangData)) {
            $cabang->update($cabangData);
        }

        $customFields = collect($validated['custom_fields'] ?? [])
            ->filter(fn($item) => !empty(trim((string) ($item['label'] ?? ''))))
            ->map(fn($item) => [
                'label'    => trim((string) $item['label']),
                'required' => !empty($item['required']) ? 1 : 0,
            ])
            ->values()
            ->all();

        $payload = [
            'fields'        => $validated['fields'] ?? [],
            'custom_fields' => $customFields,
        ];

        Storage::disk('local')->put("form_cabang/{$id}.json", json_encode($payload, JSON_PRETTY_PRINT));

        return redirect()
            ->route('panitia.cabang.form.edit', $id)
            ->with('success', 'Pengaturan form pendaftaran cabang lomba berhasil disimpan.');
    }
}