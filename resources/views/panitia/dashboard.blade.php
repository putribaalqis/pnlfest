@extends('layouts.app')

@section('title', 'Dashboard Panitia | PNL Fest')

@section('content')
@php
    $logoUrl = !empty($panitia?->logo)
        ? asset('storage/' . $panitia->logo)
        : null;
    $namaTampil = $panitia?->nama_instansi ?: Auth::user()->username;
@endphp

<div class="max-w-7xl mx-auto px-6 py-10 min-h-[80vh]">
    @if (session('success'))
        <div class="mb-6 p-3.5 rounded-2xl bg-emerald-100 text-emerald-800 text-xs font-semibold border border-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-3.5 rounded-2xl bg-red-100 text-red-700 text-xs border border-red-300">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

        <!-- KOLOM KIRI: Kartu Profil Instansi & Ringkasan Akun -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Kartu Profil Utama -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-200 text-center space-y-4">
                <div class="w-24 h-24 rounded-full mx-auto shadow-md overflow-hidden border-2 border-[#065245]/20 bg-[#065245] text-[#FAF3DC] flex items-center justify-center">
                    @if ($logoUrl)
                        <img id="sidebarLogoPreview" src="{{ $logoUrl }}" alt="Logo {{ $namaTampil }}" class="w-full h-full object-cover">
                    @else
                        <span id="sidebarInitial" class="text-2xl font-serif font-bold">
                            {{ strtoupper(substr($namaTampil, 0, 1)) }}
                        </span>
                        <img id="sidebarLogoPreview" src="" alt="Preview Logo" class="hidden w-full h-full object-cover">
                    @endif
                </div>

                <div>
                    <h3 class="font-serif font-bold text-lg text-[#5C1D18] break-words">
                        {{ $namaTampil }}
                    </h3>
                    @if (!empty($panitia?->nama_ketua))
                        <p class="text-xs font-medium text-[#065245] mt-0.5">
                            PJ / Ketua: {{ $panitia->nama_ketua }}
                        </p>
                    @endif
                    <p class="text-xs text-gray-500 truncate mt-0.5">{{ Auth::user()->email }}</p>
                </div>

                @if (empty($panitia?->nama_instansi))
                    <div class="p-2.5 rounded-2xl bg-amber-50 border border-amber-200 text-[11px] text-amber-800 font-medium">
                        Lengkapi nama instansi agar tampil sebagai penyelenggara event.
                    </div>
                @endif

                <div class="flex items-center justify-center gap-2 pt-2 border-t border-gray-100">
                    <form action="{{ route('logout') }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-600 font-serif text-xs font-bold py-2.5 rounded-full transition-all">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>

            <!-- Ringkasan Akun -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-200 space-y-4">
                <h4 class="font-serif font-bold text-sm text-[#5C1D18]">Ringkasan Akun</h4>
                <div class="p-4 bg-[#FAF3DC]/50 rounded-2xl border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 font-medium">Event Diajukan</p>
                        <h5 class="font-serif font-bold text-xl text-[#065245]">{{ $jumlahEvent ?? 0 }}</h5>
                    </div>
                    <span class="text-xl"></span>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: Navigasi Tab, Form Profil Instansi & Event Pending -->
        <div class="lg:col-span-3 space-y-6">

            <!-- Tab Navigasi Atas -->
            <div class="flex items-center gap-3 overflow-x-auto pb-2">
                <a href="#profil" class="px-5 py-2.5 bg-[#065245] text-[#FAF3DC] rounded-full text-xs font-serif font-bold shadow-sm whitespace-nowrap">
                    🏛️ Profil Instansi
                </a>
                <a href="{{ route('panitia.event.create') }}" class="px-5 py-2.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 rounded-full text-xs font-serif font-bold transition-all whitespace-nowrap">
                    ➕ Buat Event Baru
                </a>
                <a href="#event-pending" class="px-5 py-2.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 rounded-full text-xs font-serif font-bold transition-all whitespace-nowrap">
                    ⏳ Menunggu Persetujuan
                </a>
            </div>

            <!-- Konten Utama: Form Profil Instansi -->
            <div id="profil" class="bg-white rounded-3xl p-8 shadow-sm border border-gray-200 space-y-6">
                <div>
                    <h3 class="font-serif text-xl font-bold text-[#5C1D18]">Profil Instansi / Penyelenggara</h3>
                    <p class="text-xs text-gray-500 mt-1">
                        Data instansi dan foto/logo profil akan digunakan sebagai identitas penyelenggara event.
                    </p>
                </div>

                <form action="{{ route('panitia.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <!-- Upload Foto Profil / Logo Instansi -->
                    <div class="p-4 rounded-2xl bg-[#FAF3DC]/60 border border-[#5C1D18]/15 flex flex-col sm:flex-row sm:items-center gap-4">
                        <div class="w-20 h-20 rounded-2xl overflow-hidden bg-white border border-[#5C1D18]/20 flex items-center justify-center shrink-0">
                            @if ($logoUrl)
                                <img id="formLogoPreview" src="{{ $logoUrl }}" alt="Logo Instansi" class="w-full h-full object-cover">
                            @else
                                <span id="formLogoPlaceholder" class="text-xs font-bold text-gray-400">No Foto</span>
                                <img id="formLogoPreview" src="" alt="Preview Logo" class="hidden w-full h-full object-cover">
                            @endif
                        </div>

                        <div class="flex-1 space-y-1.5">
                            <label class="block text-xs font-bold text-gray-700">Foto Profil / Logo Instansi</label>
                            <input type="file" name="logo" id="logoInput" accept="image/png,image/jpeg,image/jpg,image/webp"
                                   class="block w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#065245] file:text-[#FAF3DC] hover:file:opacity-90 cursor-pointer">
                            <p class="text-[11px] text-gray-500">Format JPG, JPEG, PNG, atau WEBP (maks. 2MB).</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">Nama Instansi / Penyelenggara <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_instansi"
                                   value="{{ old('nama_instansi', $panitia->nama_instansi ?? '') }}"
                                   placeholder="Contoh: BEM / UKM Sanggar Seni PNL" required
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl text-sm focus:outline-none focus:border-[#065245]">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">Nama Ketua / Penanggung Jawab</label>
                            <input type="text" name="nama_ketua"
                                   value="{{ old('nama_ketua', $panitia->nama_ketua ?? '') }}"
                                   placeholder="Nama ketua pelaksana / penanggung jawab"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl text-sm focus:outline-none focus:border-[#065245]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">Username Akun</label>
                            <input type="text" name="username"
                                   value="{{ old('username', Auth::user()->username) }}"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl text-sm focus:outline-none focus:border-[#065245]">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">Alamat Email</label>
                            <input type="email" value="{{ Auth::user()->email }}" disabled
                                   class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-2xl text-sm text-gray-500 cursor-not-allowed">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">Nomor Telepon / WhatsApp</label>
                            <input type="text" name="no_hp"
                                   value="{{ old('no_hp', $panitia->no_hp ?? '') }}"
                                   placeholder="Contoh: 081234567890"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl text-sm focus:outline-none focus:border-[#065245]">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">Instagram Instansi</label>
                            <input type="text" name="instagram"
                                   value="{{ old('instagram', $panitia->instagram ?? '') }}"
                                   placeholder="@namainstansi"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl text-sm focus:outline-none focus:border-[#065245]">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">TikTok Instansi</label>
                            <input type="text" name="tiktok"
                                   value="{{ old('tiktok', $panitia->tiktok ?? '') }}"
                                   placeholder="@namainstansi"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl text-sm focus:outline-none focus:border-[#065245]">
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-gray-100">
                        <button type="submit" class="bg-[#065245] text-[#FAF3DC] px-8 py-3 rounded-full text-xs font-serif font-bold hover:opacity-95 transition-all shadow-md">
                            Simpan Profil Instansi
                        </button>
                    </div>
                </form>
            </div>

            <!-- Event Menunggu Persetujuan -->
            <div id="event-pending" class="bg-[#F8F3E9] border border-[#5C1D18]/20 rounded-3xl p-6 shadow-xs mt-6">
                <div class="flex items-center justify-between gap-4 mb-4">
                    <div>
                        <h2 class="font-serif text-lg font-bold text-[#5C1D18]">
                            Event Menunggu Persetujuan
                        </h2>
                        <p class="text-xs text-gray-500">
                            Event yang baru diajukan akan muncul di sini sampai diverifikasi admin.
                        </p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                        {{ ($eventPending ?? collect())->count() }} Pending
                    </span>
                </div>

                @forelse (($eventPending ?? collect()) as $item)
                    <div class="bg-[#F6ECD0] border border-[#5C1D18]/10 rounded-2xl p-4 mb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4 min-w-0">
                            <img src="{{ $item->poster ? asset('storage/' . $item->poster) : asset('images/pnl.png') }}"
                                 alt="{{ $item->nama_event }}"
                                 class="w-16 h-16 rounded-xl object-cover shrink-0 border border-[#5C1D18]/15 bg-white">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="font-serif text-sm font-bold text-[#2D1A18] truncate">
                                        {{ $item->nama_event }}
                                    </h3>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-200/80 text-amber-900">
                                        Menunggu Persetujuan
                                    </span>
                                </div>
                                <p class="text-xs text-gray-600 mt-0.5">
                                    {{ $item->tanggal_mulai }}
                                    @if(!empty($item->tanggal_selesai))
                                        s/d {{ $item->tanggal_selesai }}
                                    @endif
                                    • {{ $item->lokasi }}
                                </p>
                                <p class="text-[11px] text-gray-500 mt-0.5">
                                    Kategori: {{ $item->kategori->nama_kategori ?? $item->kategori->nama ?? '-' }}
                                    • Cabang Lomba: {{ ($item->cabangLombas ?? collect())->count() }}
                                </p>
                            </div>
                        </div>

                        <div class="shrink-0">
                            <a href="{{ route('event.show', $item->getKey()) }}"
                               class="px-4 py-2 rounded-full text-xs font-semibold bg-[#1B4D3E] text-white hover:opacity-90 transition">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="bg-[#FAF3DC] border border-[#5C1D18]/10 rounded-2xl p-6 text-center text-xs text-gray-500">
                        Tidak ada event yang sedang menunggu persetujuan saat ini.
                    </div>
                @endforelse
            </div>

        </div>

    </div>
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-[#5C1D18]/10 mt-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h3 class="font-serif text-lg font-bold text-[#5C1D18]">Event Disetujui</h3>
            <p class="text-xs text-gray-500 font-serif">Event aktif milik instansimu yang dapat kamu perbarui.</p>
        </div>
        <span class="px-3 py-1 text-xs font-serif rounded-full bg-emerald-100 text-emerald-800">
            {{ $approvedEvents->count() }} Aktif
        </span>
    </div>

    @if($approvedEvents->isEmpty())
        <div class="bg-[#FAF3DC] rounded-2xl p-6 text-center text-xs font-serif text-gray-600">
            Belum ada event yang disetujui saat ini.
        </div>
    @else
        <div class="space-y-3">
            @foreach($approvedEvents as $ev)
                @php $evId = $ev->id_event ?? $ev->id; @endphp
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-2xl border border-[#5C1D18]/10 bg-[#FFFDF9]">
                    <div>
                        <h4 class="font-serif font-bold text-sm text-[#5C1D18]">{{ $ev->nama_event }}</h4>
                        <p class="text-xs text-gray-600 font-serif">
                            📅 {{ $ev->tanggal_mulai }} · 📍 {{ $ev->lokasi }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('event.show', $evId) }}"
                           class="px-4 py-1.5 rounded-full border border-[#5C1D18] text-[#5C1D18] text-xs font-serif font-bold hover:bg-[#5C1D18] hover:text-white transition-colors">
                            Lihat
                        </a>
                        <a href="{{ route('panitia.event.edit', $evId) }}"
                           class="px-4 py-1.5 rounded-full bg-[#EAA44F] text-white text-xs font-serif font-bold hover:opacity-90 transition-opacity">
                            Edit Event
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const logoInput = document.getElementById("logoInput");
        const formLogoPreview = document.getElementById("formLogoPreview");
        const formLogoPlaceholder = document.getElementById("formLogoPlaceholder");
        const sidebarLogoPreview = document.getElementById("sidebarLogoPreview");
        const sidebarInitial = document.getElementById("sidebarInitial");

        if (logoInput) {
            logoInput.addEventListener("change", function () {
                const file = this.files && this.files[0];
                if (!file) return;

                const objectUrl = URL.createObjectURL(file);

                if (formLogoPreview) {
                    formLogoPreview.src = objectUrl;
                    formLogoPreview.classList.remove("hidden");
                }
                if (formLogoPlaceholder) {
                    formLogoPlaceholder.classList.add("hidden");
                }
                if (sidebarLogoPreview) {
                    sidebarLogoPreview.src = objectUrl;
                    sidebarLogoPreview.classList.remove("hidden");
                }
                if (sidebarInitial) {
                    sidebarInitial.classList.add("hidden");
                }
            });
        }
    });
</script>
@endsection