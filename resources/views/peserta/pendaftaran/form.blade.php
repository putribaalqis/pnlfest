@extends('layouts.app')

@section('title', 'Form Pendaftaran Cabang Lomba | PNL FEST')

@section('content')
@php
    $cabangList = $event->cabangLomba ?? ($event->cabangLombas ?? collect());
    $selectedCabang = old('id_cabang', $selectedCabangId ?? ($cabangList->first()?->id_cabang ?? $cabangList->first()?->getKey() ?? ''));
    $configs = is_array($formConfigs ?? null) ? $formConfigs : [];

    $defaultNama = old('nama_lengkap', $peserta->nama_lengkap ?? (auth()->user()->nama ?? ''));
    $defaultNim = old('nim', $peserta->nim ?? '');
    $defaultProdi = old('prodi', $peserta->prodi ?? '');
    $defaultKelas = old('kelas', $peserta->kelas ?? '');
    $defaultNoHp = old('no_hp', $peserta->no_hp ?? '');
    $defaultJenisKelamin = old('jenis_kelamin', $peserta->jenis_kelamin ?? '');
    $defaultKeterangan = old('keterangan', '');

    $eventKey = $event->id_event ?? $event->getKey();
    $storeAction = \Illuminate\Support\Facades\Route::has('pendaftaran.store')
        ? route('pendaftaran.store', $eventKey)
        : url('/peserta/daftar/' . $eventKey);

    $detailEventUrl = \Illuminate\Support\Facades\Route::has('event.show')
        ? route('event.show', $eventKey)
        : url('/event/' . $eventKey);

    $encodedConfigs = json_encode($configs, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
@endphp

<div class="bg-[#F8F3E9] min-h-screen py-10 text-[#2D1A18]">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">
        <div class="bg-[#FAF3DC] border border-[#5C1D18]/20 rounded-[32px] p-6 sm:p-9 shadow-xs space-y-6">

            <!-- Header Event & Navigasi -->
            <div class="space-y-2 border-b border-[#5C1D18]/15 pb-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="px-3.5 py-1 rounded-full text-[11px] font-serif font-bold bg-[#065245] text-[#FAF3DC]">
                        {{ $event->kategori->nama_kategori ?? 'Event PNL Fest' }}
                    </span>
                    <a href="{{ $detailEventUrl }}"
                       class="inline-flex items-center gap-1.5 text-xs font-serif font-bold text-[#5C1D18] hover:underline">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        <span>Kembali ke Detail Event</span>
                    </a>
                </div>

                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#5C1D18]">
                    Formulir Pendaftaran Cabang Lomba
                </h1>
                <p class="text-xs sm:text-sm font-serif text-[#5C1D18]/80">
                    Event: <strong class="text-[#2D1A18]">{{ $event->nama_event ?? 'PNL Fest' }}</strong>
                    @if(!empty($event->lokasi))
                        <span class="mx-1.5">|</span>
                        <span>{{ $event->lokasi }}</span>
                    @endif
                </p>
            </div>

            @if (session('error'))
                <div class="p-4 rounded-2xl bg-[#5C1D18]/15 text-[#5C1D18] border border-[#5C1D18]/25 text-xs font-serif font-bold">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-[#5C1D18]/15 text-[#5C1D18] border border-[#5C1D18]/25 text-xs font-serif">
                    <p class="font-bold mb-1">Periksa kembali isian formulir:</p>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($cabangList->isEmpty())
                <div class="bg-white/90 border border-[#5C1D18]/15 rounded-2xl p-6 text-center space-y-3">
                    <p class="font-serif text-sm font-bold text-[#5C1D18]">Belum ada cabang lomba tersedia untuk event ini.</p>
                    <a href="{{ route('jelajahi') }}"
                       class="inline-block px-6 py-2.5 rounded-full bg-[#EAA44F] text-white font-serif text-xs font-bold hover:opacity-90 transition">
                        Jelajahi Event Lain
                    </a>
                </div>
            @else
                <form action="{{ $storeAction }}" method="POST" class="space-y-5" id="formPendaftaranPeserta">
                    @csrf

                    <!-- Pilih Cabang Lomba -->
                    <div class="bg-white/90 border border-[#5C1D18]/15 rounded-2xl p-4 sm:p-5 space-y-2">
                        <label for="id_cabang" class="block text-xs font-serif font-bold text-[#5C1D18]">
                            Pilih Cabang Lomba <span class="text-[#5C1D18]">*</span>
                        </label>
                        <select id="id_cabang"
                                name="id_cabang"
                                required
                                class="w-full bg-[#F3E9CE] text-[#2D1A18] rounded-full px-5 py-3 text-xs font-serif focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">
                            <option value="" disabled {{ empty($selectedCabang) ? 'selected' : '' }}>-- Pilih cabang lomba --</option>
                            @foreach ($cabangList as $cabang)
                                @php
                                    $cabId = $cabang->id_cabang ?? $cabang->getKey();
                                    $cabNama = $cabang->nama_cabang ?? ('Cabang #' . $cabId);
                                    $statusCabang = strtolower(trim((string) ($cabang->status ?? ($cabang->status_pendaftaran ?? 'buka'))));
                                    $isTutup = $statusCabang === 'tutup';
                                @endphp
                                <option value="{{ $cabId }}"
                                        data-status="{{ $statusCabang }}"
                                        {{ (string) $selectedCabang === (string) $cabId ? 'selected' : '' }}>
                                    {{ $cabNama }}{{ $isTutup ? ' (Ditutup)' : '' }}
                                </option>
                            @endforeach
                        </select>

                        <p id="cabangStatusInfo" class="text-[11px] font-serif text-[#5C1D18]/75 pt-1"></p>
                    </div>

                    <!-- Data Peserta -->
                    <div class="bg-white/90 border border-[#5C1D18]/15 rounded-2xl p-4 sm:p-6 space-y-4">
                        <h2 class="font-serif text-base font-bold text-[#5C1D18] border-b border-[#5C1D18]/10 pb-2.5">
                            Data Peserta
                        </h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="nama_lengkap" class="block text-xs font-serif font-bold text-[#5C1D18] mb-1.5">
                                    Nama Lengkap <span class="text-[#5C1D18]">*</span>
                                </label>
                                <input id="nama_lengkap"
                                       type="text"
                                       name="nama_lengkap"
                                       value="{{ $defaultNama }}"
                                       placeholder="Masukkan nama lengkap peserta"
                                       required
                                       class="w-full bg-[#F3E9CE] text-[#2D1A18] rounded-full px-5 py-3 text-xs font-serif focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">
                            </div>

                            <div>
                                <label for="nim" class="block text-xs font-serif font-bold text-[#5C1D18] mb-1.5">
                                    NIM / ID Peserta
                                </label>
                                <input id="nim"
                                       type="text"
                                       name="nim"
                                       value="{{ $defaultNim }}"
                                       placeholder="Contoh: 2024573010001"
                                       class="w-full bg-[#F3E9CE] text-[#2D1A18] rounded-full px-5 py-3 text-xs font-serif focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="prodi" class="block text-xs font-serif font-bold text-[#5C1D18] mb-1.5">
                                    Program Studi / Jurusan <span class="text-[#5C1D18]">*</span>
                                </label>
                                <input id="prodi"
                                       type="text"
                                       name="prodi"
                                       value="{{ $defaultProdi }}"
                                       placeholder="Contoh: Teknik Informatika"
                                       required
                                       class="w-full bg-[#F3E9CE] text-[#2D1A18] rounded-full px-5 py-3 text-xs font-serif focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">
                            </div>

                            <div>
                                <label for="kelas" class="block text-xs font-serif font-bold text-[#5C1D18] mb-1.5">
                                    Kelas
                                </label>
                                <input id="kelas"
                                       type="text"
                                       name="kelas"
                                       value="{{ $defaultKelas }}"
                                       placeholder="Contoh: TI 2B"
                                       class="w-full bg-[#F3E9CE] text-[#2D1A18] rounded-full px-5 py-3 text-xs font-serif focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="no_hp" class="block text-xs font-serif font-bold text-[#5C1D18] mb-1.5">
                                    Nomor WhatsApp / HP <span class="text-[#5C1D18]">*</span>
                                </label>
                                <input id="no_hp"
                                       type="text"
                                       name="no_hp"
                                       value="{{ $defaultNoHp }}"
                                       placeholder="Contoh: 081234567890"
                                       required
                                       class="w-full bg-[#F3E9CE] text-[#2D1A18] rounded-full px-5 py-3 text-xs font-serif focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">
                            </div>

                            <div>
                                <label for="jenis_kelamin" class="block text-xs font-serif font-bold text-[#5C1D18] mb-1.5">
                                    Jenis Kelamin
                                </label>
                                <select id="jenis_kelamin"
                                        name="jenis_kelamin"
                                        class="w-full bg-[#F3E9CE] text-[#2D1A18] rounded-full px-5 py-3 text-xs font-serif focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">
                                    <option value="" {{ $defaultJenisKelamin === '' ? 'selected' : '' }}>-- Pilih jenis kelamin --</option>
                                    <option value="Laki-laki" {{ $defaultJenisKelamin === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ $defaultJenisKelamin === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="keterangan" class="block text-xs font-serif font-bold text-[#5C1D18] mb-1.5">
                                Keterangan / Catatan Tambahan
                            </label>
                            <textarea id="keterangan"
                                      name="keterangan"
                                      rows="3"
                                      placeholder="Tuliskan nama tim, asal instansi, atau catatan tambahan jika diperlukan"
                                      class="w-full bg-[#F3E9CE] text-[#2D1A18] rounded-2xl px-5 py-3 text-xs font-serif focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">{{ $defaultKeterangan }}</textarea>
                        </div>

                        <!-- Ketentuan Tambahan Cabang (Jika Diatur Panitia) -->
                        <div id="customFieldsPreview" class="hidden pt-2 border-t border-[#5C1D18]/10 space-y-2">
                            <p class="text-xs font-serif font-bold text-[#5C1D18]">Catatan Ketentuan Cabang:</p>
                            <ul id="customFieldsList" class="list-disc list-inside text-xs font-serif text-[#5C1D18]/80 space-y-1"></ul>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="pt-2 flex flex-wrap items-center justify-end gap-3">
                        <a href="{{ $detailEventUrl }}"
                           class="px-6 py-3 rounded-full bg-[#F3E9CE] text-[#5C1D18] border border-[#5C1D18]/20 font-serif text-xs font-bold hover:opacity-90 transition">
                            Batal
                        </a>
                        <button type="submit"
                                id="btnSubmitDaftar"
                                class="inline-flex items-center gap-2 px-8 py-3 rounded-full bg-[#EAA44F] text-white font-serif text-xs font-bold shadow-md hover:opacity-90 active:scale-95 transition cursor-pointer">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>Kirim Pendaftaran</span>
                        </button>
                    </div>
                </form>
            @endif

        </div>
    </div>
</div>

@if ($cabangList->isNotEmpty())
<div id="cabangConfigPayload"
     data-configs="{{ $encodedConfigs }}"
     class="hidden"></div>

<script>
    (function () {
        const selectCabang = document.getElementById('id_cabang');
        const statusInfo = document.getElementById('cabangStatusInfo');
        const btnSubmit = document.getElementById('btnSubmitDaftar');
        const customBox = document.getElementById('customFieldsPreview');
        const customList = document.getElementById('customFieldsList');
        const payloadEl = document.getElementById('cabangConfigPayload');

        let cabangConfigs = {};
        if (payloadEl && payloadEl.dataset.configs) {
            try {
                cabangConfigs = JSON.parse(payloadEl.dataset.configs) || {};
            } catch (e) {
                cabangConfigs = {};
            }
        }

        function refreshCabangState() {
            if (!selectCabang) return;
            const selectedOption = selectCabang.options[selectCabang.selectedIndex];
            const cabangId = selectCabang.value;
            const status = selectedOption ? (selectedOption.dataset.status || 'buka') : 'buka';

            if (!cabangId) {
                if (statusInfo) statusInfo.textContent = 'Pilih salah satu cabang lomba untuk melanjutkan.';
                if (btnSubmit) btnSubmit.disabled = false;
                if (customBox) customBox.classList.add('hidden');
                return;
            }

            if (status === 'tutup') {
                if (statusInfo) {
                    statusInfo.textContent = 'Pendaftaran untuk cabang lomba ini sedang ditutup.';
                    statusInfo.className = 'text-[11px] font-serif font-bold text-[#5C1D18] pt-1';
                }
                if (btnSubmit) {
                    btnSubmit.disabled = true;
                    btnSubmit.classList.add('opacity-50', 'cursor-not-allowed');
                }
            } else {
                if (statusInfo) {
                    statusInfo.textContent = 'Pendaftaran cabang lomba dibuka.';
                    statusInfo.className = 'text-[11px] font-serif font-bold text-[#065245] pt-1';
                }
                if (btnSubmit) {
                    btnSubmit.disabled = false;
                    btnSubmit.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }

            const cfg = cabangConfigs[cabangId] || null;
            const extraItems = cfg && Array.isArray(cfg.custom_fields) ? cfg.custom_fields : [];

            if (customBox && customList) {
                customList.innerHTML = '';
                if (extraItems.length > 0) {
                    extraItems.forEach((item) => {
                        if (!item || !item.label) return;
                        const li = document.createElement('li');
                        li.textContent = item.label + (item.required ? ' (Wajib)' : ' (Opsional)');
                        customList.appendChild(li);
                    });
                    customBox.classList.toggle('hidden', customList.children.length === 0);
                } else {
                    customBox.classList.add('hidden');
                }
            }
        }

        if (selectCabang) {
            selectCabang.addEventListener('change', refreshCabangState);
            refreshCabangState();
        }
    })();
</script>
@endif
@endsection