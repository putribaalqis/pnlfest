@extends('layouts.auth')

@section('title', 'Lupa Password | PNL Fest')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-[#FFF1DE] px-4">
    <div class="w-full max-w-md bg-[#FAF3DC] border border-[#72231C]/15 rounded-3xl p-8 shadow-md space-y-6">
        <div class="text-center space-y-1">
            <h1 class="font-serif text-2xl font-bold text-[#72231C]">Lupa Password</h1>
            <p class="text-xs text-[#72231C]/75">Masukkan email terdaftar untuk menerima tautan reset password.</p>
        </div>

        @if (session('status'))
            <div class="p-3 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-3 rounded-xl bg-red-100 text-red-700 text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-[#72231C] mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-2.5 rounded-2xl bg-white border border-[#72231C]/20 text-sm focus:outline-none focus:border-[#72231C]">
            </div>

            <button type="submit" class="w-full bg-[#72231C] text-[#FAF3DC] font-serif text-xs font-bold py-3 rounded-full hover:opacity-95 transition">
                Kirim Link Reset
            </button>
        </form>

        <div class="text-center">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-[#065245] hover:underline">
                Kembali ke Halaman Masuk
            </a>
        </div>
    </div>
</div>
@endsection