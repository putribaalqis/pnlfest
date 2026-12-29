<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Event | PNL FEST</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F3E9] text-[#2D1A18] min-h-screen flex flex-col font-sans">

    <!-- BANNER ATAS -->
    <section class="w-full">
        <img src="{{ asset('images/banner.png') }}" alt="Banner PNL Fest" class="w-full h-36 sm:h-48 object-cover block">
    </section>

    <main class="flex-grow max-w-3xl w-full mx-auto px-4 sm:px-6 py-10">
        <div class="bg-[#F8F3E9] border border-[#5C1D18]/25 rounded-[36px] p-7 sm:p-10 shadow-xs">

            <!-- Logo Tengah -->
            <div class="flex justify-center mb-4">
                <img src="{{ asset('images/logo.png') }}" alt="Logo PNL Fest" class="h-11 w-auto object-contain">
            </div>

            <h1 class="font-serif text-xl sm:text-2xl font-bold text-center text-[#5C1D18] mb-2">
                Buat Event Baru
            </h1>
            <p class="text-xs text-center text-[#5C1D18]/70 mb-6">
                Lengkapi informasi acara, poster, juknis, dan cabang lomba.
            </p>

            @if (session('success'))
                <div class="mb-5 p-3.5 rounded-2xl bg-emerald-100 text-emerald-800 text-xs font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 p-3.5 rounded-2xl bg-red-100 text-red-700 text-xs font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 p-3.5 rounded-2xl bg-red-100 text-red-700 text-xs">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('panitia.event.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <!-- Nama Event -->
                <div>
                    <label class="block text-xs font-bold text-[#5C1D18] mb-1.5">Nama Event</label>
                    <input type="text" name="nama_event" value="{{ old('nama_event') }}" required
                           placeholder="Contoh: Festival Seni Aneuk Nanggroe IX"
                           class="w-full bg-[#F3E9CE] rounded-full px-5 py-3 text-xs focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">
                </div>

                <!-- Kategori & Lokasi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#5C1D18] mb-1.5">Kategori</label>
                        <select name="id_kategori" required
                                class="w-full bg-[#F3E9CE] rounded-full px-5 py-3 text-xs focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">
                            <option value="">Pilih Kategori</option>
                            @foreach ($kategoris ?? collect() as $kategori)
                                @php $katId = $kategori->id_kategori ?? $kategori->id; @endphp
                                <option value="{{ $katId }}" @selected(old('id_kategori') == $katId)>
                                    {{ $kategori->nama_kategori ?? $kategori->nama ?? 'Kategori' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#5C1D18] mb-1.5">Lokasi</label>
                        <input type="text" name="lokasi" value="{{ old('lokasi') }}" required
                               placeholder="Contoh: Auditorium Politeknik Negeri Lhokseumawe"
                               class="w-full bg-[#F3E9CE] rounded-full px-5 py-3 text-xs focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">
                    </div>
                </div>

                <!-- Tanggal Mulai, Tanggal Selesai & Waktu -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#5C1D18] mb-1.5">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required
                               class="w-full bg-[#F3E9CE] rounded-full px-4 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#5C1D18] mb-1.5">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}"
                               class="w-full bg-[#F3E9CE] rounded-full px-4 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#5C1D18] mb-1.5">Waktu</label>
                        <input type="text" name="waktu" value="{{ old('waktu') }}" placeholder="08.00 - 16.00"
                               class="w-full bg-[#F3E9CE] rounded-full px-4 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">
                    </div>
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="block text-xs font-bold text-[#5C1D18] mb-1.5">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" required placeholder="Tuliskan deskripsi event..."
                              class="w-full bg-[#F3E9CE] rounded-2xl px-5 py-3 text-xs focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">{{ old('deskripsi') }}</textarea>
                </div>

                <!-- Upload Poster & Juknis -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#5C1D18] mb-1.5">Poster Event</label>
                        <input type="file" name="poster" id="posterInput" accept="image/*"
                               class="w-full text-xs file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#F3E9CE] file:text-[#5C1D18]">
                        <img id="posterPreview" src="" alt="Preview Poster"
                             class="hidden mt-3 max-h-40 rounded-2xl border border-[#5C1D18]/20 object-contain">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#5C1D18] mb-1.5">Juknis (PDF / DOC / DOCX)</label>
                        <input type="file" name="juknis" accept=".pdf,.doc,.docx"
                               class="w-full text-xs file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#F3E9CE] file:text-[#5C1D18]">
                    </div>
                </div>

                <!-- Cabang Lomba Dinamis -->
                <div class="pt-3 border-t border-[#5C1D18]/15">
                    <label class="inline-flex items-center gap-2 text-xs font-bold text-[#5C1D18] cursor-pointer">
                        <input type="checkbox" name="has_cabang" id="hasCabangCheckbox" value="1"
                               @checked(old('has_cabang')) class="rounded text-[#EAA44F]">
                        <span>Event ini memiliki Cabang Lomba</span>
                    </label>

                    <div id="cabangSection" class="{{ old('has_cabang') ? '' : 'hidden' }} mt-3 space-y-2.5">
                        <div id="cabangList" class="space-y-2">
                            @foreach (old('nama_cabang', ['']) as $cabangVal)
                                <div class="flex items-center gap-2 cabang-row">
                                    <input type="text" name="nama_cabang[]" value="{{ $cabangVal }}"
                                           placeholder="Nama cabang lomba (misal: Vokal Solo)"
                                           class="flex-1 bg-[#F3E9CE] rounded-full px-4 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">
                                    <button type="button" class="remove-cabang-btn px-3.5 py-2 rounded-full text-xs font-semibold bg-red-100 text-red-700 hover:bg-red-200 cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            @endforeach
                        </div>

                        <button type="button" id="addCabangBtn"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold bg-[#1B4D3E] text-white hover:opacity-90 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"></path>
                            </svg>
                            <span>Tambah Cabang Lomba</span>
                        </button>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="pt-4 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ \Illuminate\Support\Facades\Route::has('panitia.dashboard') ? route('panitia.dashboard') : url('/panitia/dashboard') }}"
                       class="px-7 py-3 rounded-full bg-[#F3E9CE] text-[#5C1D18] text-xs font-bold hover:opacity-90 transition">
                        Kembali
                    </a>
                    <button type="submit"
                            class="px-10 py-3 rounded-full bg-[#EAA44F] text-white text-xs font-bold shadow-md hover:opacity-90 active:scale-95 transition cursor-pointer">
                        Ajukan Event
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const posterInput = document.getElementById("posterInput");
            const posterPreview = document.getElementById("posterPreview");
            const hasCabangCheckbox = document.getElementById("hasCabangCheckbox");
            const cabangSection = document.getElementById("cabangSection");
            const cabangList = document.getElementById("cabangList");
            const addCabangBtn = document.getElementById("addCabangBtn");

            if (posterInput && posterPreview) {
                posterInput.addEventListener("change", function () {
                    const file = this.files && this.files[0];
                    if (file) {
                        posterPreview.src = URL.createObjectURL(file);
                        posterPreview.classList.remove("hidden");
                    } else {
                        posterPreview.src = "";
                        posterPreview.classList.add("hidden");
                    }
                });
            }

            if (hasCabangCheckbox && cabangSection) {
                hasCabangCheckbox.addEventListener("change", function () {
                    cabangSection.classList.toggle("hidden", !this.checked);
                });
            }

            if (addCabangBtn && cabangList) {
                addCabangBtn.addEventListener("click", function () {
                    const row = document.createElement("div");
                    row.className = "flex items-center gap-2 cabang-row";
                    row.innerHTML = `
                        <input type="text" name="nama_cabang[]"
                               placeholder="Nama cabang lomba (misal: Band Competition)"
                               class="flex-1 bg-[#F3E9CE] rounded-full px-4 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-[#EAA44F]">
                        <button type="button" class="remove-cabang-btn px-3.5 py-2 rounded-full text-xs font-semibold bg-red-100 text-red-700 hover:bg-red-200 cursor-pointer">
                            Hapus
                        </button>
                    `;
                    cabangList.appendChild(row);
                });

                cabangList.addEventListener("click", function (e) {
                    if (e.target.classList.contains("remove-cabang-btn")) {
                        const rows = cabangList.querySelectorAll(".cabang-row");
                        if (rows.length > 1) {
                            e.target.closest(".cabang-row").remove();
                        } else {
                            const input = rows[0].querySelector("input");
                            if (input) input.value = "";
                        }
                    }
                });
            }
        });
    </script>

</body>
</html>