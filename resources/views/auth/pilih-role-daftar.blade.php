@extends('layouts.auth')

@section('title', 'Pilih Peran Pendaftaran | PNL FEST')

@section('content')
<div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-200 text-center space-y-6">
    
    <h2 class="font-serif text-2xl font-bold text-[#5C1D18]">Pilih Peran Pendaftaran</h2>
    <p class="text-xs text-gray-500">Silakan pilih peran Anda untuk melanjutkan pendaftaran akun PNL Fest.</p>

    <div class="flex flex-col space-y-4">
        <!-- Tombol Daftar Panitia -->
        <a href="{{ route('register', ['role' => 'panitia']) }}" class="w-full bg-[#EAA44F] hover:opacity-95 text-[#FAF3DC] font-serif font-bold py-3 rounded-full transition-all duration-200 shadow-sm active:scale-95">
            Panitia
        </a>

        <!-- Tombol Daftar Peserta -->
        <a href="{{ route('register', ['role' => 'peserta']) }}" class="w-full bg-[#5C1D18] hover:opacity-90 text-[#FAF3DC] font-serif font-bold py-3 rounded-full transition-all duration-200 shadow-sm active:scale-95">
            Peserta
        </a>
    </div>

</div>
@endsection