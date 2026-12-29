@extends('layouts.auth')

@section('title', 'Pilih Peran Masuk | PNL FEST')

@section('content')
<div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-200 text-center space-y-6">

    <h2 class="font-serif text-2xl font-bold text-[#5C1D18]">Pilih Peran Masuk</h2>
    <p class="text-xs text-gray-500">Silakan pilih peran Anda untuk masuk ke akun PNL Fest.</p>

    <div class="flex flex-col space-y-3.5">
        <!-- Admin -->
        <a href="{{ route('login', ['role' => 'admin']) }}"
           class="w-full bg-[#065245] hover:opacity-95 text-[#FAF3DC] font-serif font-bold py-3 rounded-full transition-all duration-200 shadow-sm active:scale-95">
            Admin
        </a>

        <!-- Panitia -->
        <a href="{{ route('login', ['role' => 'panitia']) }}"
           class="w-full bg-[#EAA44F] hover:opacity-95 text-[#FAF3DC] font-serif font-bold py-3 rounded-full transition-all duration-200 shadow-sm active:scale-95">
            Panitia
        </a>

        <!-- Peserta -->
        <a href="{{ route('login', ['role' => 'peserta']) }}"
           class="w-full bg-[#5C1D18] hover:opacity-90 text-[#FAF3DC] font-serif font-bold py-3 rounded-full transition-all duration-200 shadow-sm active:scale-95">
            Peserta
        </a>
    </div>

    <div class="text-xs text-gray-400 pt-2">
        Belum punya akun?
        <a href="{{ route('pilih.role.daftar') }}" class="text-[#EAA44F] font-semibold hover:underline">Daftar di sini</a>
    </div>

</div>
@endsection