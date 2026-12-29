<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Form Pendaftaran | {{ $cabang->nama_cabang ?? 'Cabang Lomba' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F3E9] text-[#2D1A18] min-h-screen flex flex-col font-sans">
@php
    $eventId = $event->id_event ?? $event->id ?? ($cabang->id_event ?? request()->route('event'));
    $cabangId = $cabang->id_cabang ?? $cabang->id ?? request()->route('id');
    $namaCabang = $cabang->nama_cabang ?? $cabang->nama_lomba ?? $cabang->nama ?? 'Cabang Lomba';
    $tanggalCabang = $cabang->tanggal ?? $cabang->tanggal_pelaksanaan ?? ($event->tanggal_mulai ?? 'Jadwal TBA');
    $waktuCabang = $cabang->waktu ?? $cabang->waktu_pelaksanaan ?? ($event->waktu ?? ($event->jam_mulai ?? ''));
    $lokasiCabang = $cabang->lokasi ?? ($event->lokasi ?? 'Auditorium Politeknik Negeri Lhokseumawe');

    $config = is_array($formConfig ?? null) ? $formConfig : [];
    $fields = [
        'nama_peserta' => ['label' => 'Nama Peserta / Nama Tim', 'default_on' => true],
        'asal_instansi' => ['label' => 'Asal Instansi / Sekolah / Kampus', 'default_on' => true],
        'no_hp' => ['label' => 'Nomor WhatsApp', 'default_on' => true],
        'email' => ['label' => 'Email Peserta', 'default_on' => true],
        'anggota_tim' => ['label' => 'Daftar Anggota Tim (Beregu)', 'default_on' => false],
        'berkas' => ['label' => 'Upload Berkas Persyaratan', 'default_on' => true],
        'bukti_pembayaran' => ['label' => 'Upload Bukti Pembayaran', 'default_on' => false],
        'link_karya' => ['label' => 'Link Karya / Video / Portofolio', 'default_on' => false],
        'catatan' => ['label' => 'Catatan Tambahan', 'default_on' => false],
    ];

    $customFieldsOld = old('custom_fields');
    $customFieldsData = is_array($customFieldsOld)
        ? $customFieldsOld
        : (is_array($config['custom_fields'] ?? null) && count($config['custom_fields']) > 0
            ? $config['custom_fields']
            : [['label' => '', 'required' => 0]]);

    $updateUrl = \Illuminate\Support\Facades\Route::has('panitia.cabang.form.update')
        ? route('panitia.cabang.form.update', $cabangId)
        : url('/panitia/cabang/' . $cabangId . '/form');

    $kembaliUrl = $eventId
        ? (\Illuminate\Support\Facades\Route::has('event.show') ? route('event.show', $eventId) : url('/event/' . $eventId))
        : (\Illuminate\Support\Facades\Route::has('panitia.dashboard') ? route('panitia.dashboard') : url('/panitia/dashboard'));
@endphp

    <!-- BANNER ATAS -->
    <section class="w-full">
        <img src="{{ asset('images/banner.png') }}" alt="Banner PNL Fest" class="w-full h-36 sm:h-48 object-cover block">
    </section>

    <main class="flex-grow max-w-3xl w-full mx-auto px-4 sm:px-6 py-10">
        <div class="bg-[#FAF3DC] border border-[#5C1D18]/25 rounded-[36px] p-7 sm:p-10 shadow-xs">

            <!-- Logo Tengah -->
            <div class="flex justify-center mb-4">
                <img src="{{ asset('images/logo.png') }}" alt="Logo PNL Fest" class="h-11 w-auto object-contain">
            </div>

            <h1 class="font-serif text-xl sm:text-2xl font-bold text-center text-[#5C1D18] mb-1">
                Pengaturan Form Pendaftaran User
            </h1>
            <p class="text-xs text-center text-[#5C1D18]/75 mb-6">
                {{ $event->nama_event ?? 'PNL FEST' }} — {{ $namaCabang }}
            </p>

            <!-- Ringkasan Cabang -->
            <div class="bg-[#F8F3E9] border border-[#5C1D18]/15 rounded-2xl p-4 mb-6 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <div class="font-serif text-base font-bold text-[#5C1D18]">{{ $namaCabang }}</div>
                    <div class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-[#5C1D18]/85">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-[#5C1D18] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <span>{{ $tanggalCabang }}{{ $waktuCabang ? ' • ' . $waktuCabang : '' }}</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-[#5C1D18] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 21s-7-6.35-7-11.5a7 7 0 0 1 14 0C19 14.65 12 21 12 21z"></path>
                                <circle cx="12" cy="9.5" r="2.5"></circle>
                            </svg>
                            <span>{{ $lokasiCabang }}</span>
                        </span>
                    </div>
                </div>
            </div>

            @if (session('success'))
                <div class="mb-5 p-3.5 rounded-2xl bg-[#065245]/15 text-[#065245] border border-[#065245]/25 text-xs font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 p-3.5 rounded-2xl bg-[#5C1D18]/15 text-[#5C1D18] border border-[#5C1D18]/25 text-xs">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ $updateUrl }}"
                  method="POST"
                  class="space-y-4">
                @csrf
                @method('PUT')

                <!-- Status Pendaftaran & Kuota -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#5C1D18] mb-1.5">Status Pendaftaran User</label>
                        @php $statusDaftar = old('status_pendaftaran', $cabang->status_pendaftaran ?? 'buka'); @endphp
                        <select name="status_pendaftaran"
                                class="w-full bg-[#F3E9CE] text-[#2D1A18] rounded-full px-5 py-3 text-xs focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">
                            <option value="buka" @selected($statusDaftar === 'buka')>Dibuka</option>
                            <option value="tutup" @selected($statusDaftar === 'tutup')>Ditutup</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#5C1D18] mb-1.5">Kuota Peserta / Tim (Opsional)</label>
                        <input type="number"
                               name="kuota"
                               min="0"
                               value="{{ old('kuota', $cabang->kuota ?? '') }}"
                               placeholder="Contoh: 30"
                               class="w-full bg-[#F3E9CE] text-[#2D1A18] rounded-full px-5 py-3 text-xs focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">
                    </div>
                </div>

                <!-- Pilihan Field Form User -->
                <div class="pt-2">
                    <label class="block text-xs font-bold text-[#5C1D18] mb-2">Field yang Ditampilkan ke User</label>
                    <div class="space-y-2.5">
                        @foreach ($fields as $key => $meta)
                            @php
                                $activeVal = old("fields.$key.enabled", $config['fields'][$key]['enabled'] ?? $meta['default_on']);
                                $reqVal = old("fields.$key.required", $config['fields'][$key]['required'] ?? ($key === 'nama_peserta' || $key === 'no_hp'));
                            @endphp
                            <div class="bg-[#F3E9CE] rounded-2xl px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <label class="inline-flex items-center gap-2.5 text-xs font-bold text-[#2D1A18] cursor-pointer">
                                    <input type="hidden" name="fields[{{ $key }}][enabled]" value="0">
                                    <input type="checkbox"
                                           name="fields[{{ $key }}][enabled]"
                                           value="1"
                                           @checked((bool) $activeVal)
                                           class="rounded accent-[#5C1D18]">
                                    <span>{{ $meta['label'] }}</span>
                                </label>

                                <label class="inline-flex items-center gap-2 text-xs text-[#5C1D18] cursor-pointer">
                                    <input type="hidden" name="fields[{{ $key }}][required]" value="0">
                                    <input type="checkbox"
                                           name="fields[{{ $key }}][required]"
                                           value="1"
                                           @checked((bool) $reqVal)
                                           class="rounded accent-[#5C1D18]">
                                    <span>Wajib diisi</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Field Tambahan Kustom -->
                <div class="pt-3 border-t border-[#5C1D18]/15">
                    <label class="block text-xs font-bold text-[#5C1D18] mb-2">Field Tambahan Khusus Cabang</label>
                    <div id="customFieldList" class="space-y-2">
                        @foreach ($customFieldsData as $idx => $cf)
                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 custom-field-row">
                                <input type="text"
                                       name="custom_fields[{{ $idx }}][label]"
                                       value="{{ $cf['label'] ?? '' }}"
                                       placeholder="Nama field (misal: Judul Lagu / Link Drive)"
                                       class="flex-1 bg-[#F3E9CE] text-[#2D1A18] rounded-full px-4 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">
                                <label class="inline-flex items-center gap-1.5 px-3 text-xs text-[#5C1D18] shrink-0">
                                    <input type="checkbox"
                                           name="custom_fields[{{ $idx }}][required]"
                                           value="1"
                                           @checked(!empty($cf['required']))
                                           class="rounded accent-[#5C1D18]">
                                    <span>Wajib</span>
                                </label>
                                <button type="button" class="remove-field-btn px-3.5 py-2 rounded-full text-xs font-semibold bg-[#5C1D18]/15 text-[#5C1D18] hover:bg-[#5C1D18] hover:text-[#FAF3DC] transition cursor-pointer">
                                    Hapus
                                </button>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" id="addCustomFieldBtn"
                            class="mt-2.5 inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold bg-[#065245] text-[#FAF3DC] hover:opacity-90 transition cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"></path>
                        </svg>
                        <span>Tambah Field Tambahan</span>
                    </button>
                </div>

                <!-- Tombol Aksi -->
                <div class="pt-4 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ $kembaliUrl }}"
                       class="px-7 py-3 rounded-full bg-[#F3E9CE] text-[#5C1D18] text-xs font-bold hover:opacity-90 transition">
                        Kembali
                    </a>
                    <button type="submit"
                            class="px-10 py-3 rounded-full bg-[#EAA44F] text-white text-xs font-bold shadow-md hover:opacity-90 active:scale-95 transition cursor-pointer">
                        Simpan Form Pendaftaran
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const list = document.getElementById("customFieldList");
            const addBtn = document.getElementById("addCustomFieldBtn");

            if (!list || !addBtn) return;

            addBtn.addEventListener("click", function () {
                const index = list.querySelectorAll(".custom-field-row").length;
                const row = document.createElement("div");
                row.className = "flex flex-col sm:flex-row items-stretch sm:items-center gap-2 custom-field-row";
                row.innerHTML = `
                    <input type="text"
                           name="custom_fields[${index}][label]"
                           placeholder="Nama field (misal: Judul Lagu / Link Drive)"
                           class="flex-1 bg-[#F3E9CE] text-[#2D1A18] rounded-full px-4 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">
                    <label class="inline-flex items-center gap-1.5 px-3 text-xs text-[#5C1D18] shrink-0">
                        <input type="checkbox"
                               name="custom_fields[${index}][required]"
                               value="1"
                               class="rounded accent-[#5C1D18]">
                        <span>Wajib</span>
                    </label>
                    <button type="button" class="remove-field-btn px-3.5 py-2 rounded-full text-xs font-semibold bg-[#5C1D18]/15 text-[#5C1D18] hover:bg-[#5C1D18] hover:text-[#FAF3DC] transition cursor-pointer">
                        Hapus
                    </button>
                `;
                list.appendChild(row);
            });

            list.addEventListener("click", function (e) {
                if (e.target.classList.contains("remove-field-btn")) {
                    const rows = list.querySelectorAll(".custom-field-row");
                    if (rows.length > 1) {
                        e.target.closest(".custom-field-row").remove();
                    } else {
                        const input = rows[0].querySelector("input[type='text']");
                        if (input) input.value = "";
                    }
                }
            });
        });
    </script>

</body>
</html>