@extends('layouts.auth')

@section('title', 'Reset Password | PNL Fest')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-[#FFF1DE] px-4">
    <div class="w-full max-w-md bg-[#FAF3DC] border border-[#72231C]/15 rounded-3xl p-8 shadow-md space-y-6">
        <div class="text-center space-y-1">
            <h1 class="font-serif text-2xl font-bold text-[#72231C]">Buat Password Baru</h1>
            <p class="text-xs text-[#72231C]/75">Masukkan password baru untuk akun PNL Fest kamu.</p>
        </div>

        @if ($errors->any())
            <div class="p-3 rounded-xl bg-red-100 text-red-700 text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label class="block text-xs font-bold text-[#72231C] mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', $email) }}" required
                       class="w-full px-4 py-2.5 rounded-2xl bg-white border border-[#72231C]/20 text-sm focus:outline-none focus:border-[#72231C]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#72231C] mb-1.5">Password Baru</label>
                <input type="password" name="password" required
                       class="w-full px-4 py-2.5 rounded-2xl bg-white border border-[#72231C]/20 text-sm focus:outline-none focus:border-[#72231C]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#72231C] mb-1.5">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" required
                       class="w-full px-4 py-2.5 rounded-2xl bg-white border border-[#72231C]/20 text-sm focus:outline-none focus:border-[#72231C]">
            </div>

            <button type="submit" class="w-full bg-[#72231C] text-[#FAF3DC] font-serif text-xs font-bold py-3 rounded-full hover:opacity-95 transition">
                Simpan Password Baru
            </button>
        </form>
    </div>
</div>
@endsection