@extends('layouts.app')

@section('title', 'Daftar ' . $cabang->nama_cabang . ' | PNL FEST')

@section('content')
<div class="max-w-xl mx-auto px-6 py-10">
    <a href="{{ route('event.show', $cabang->id_event) }}" class="text-sm hover:underline">&larr; Kembali ke detail event</a>

    <form method="POST" action="{{ route('pendaftaran.store', $cabang->id_cabang) }}" enctype="multipart/form-data"
          class="bg-white p-8 rounded-xl shadow space-y-4 mt-4">
        @csrf
        <h1 class="font-serif text-2xl font-bold">Pendaftaran Lomba</h1>

        <div class="text-sm bg-[#fbeecb] rounded-lg p-4 space-y-1">
            <p><span class="font-semibold">Event:</span> {{ $cabang->event->nama_event }}</p>
            <p><span class="font-semibold">Cabang:</span> {{ $cabang->nama_cabang }}</p>
            <p><span class="font-semibold">Sisa kuota:</span> {{ max($cabang->kuota - $cabang->pendaftaran_count, 0) }} dari {{ $cabang->kuota }}</p>
        </div>

        @if ($errors->any())
            <div class="text-sm text-red-600 bg-red-50 p-3 rounded">
                @foreach ($errors->all() as $pesan)
                    <p>{{ $pesan }}</p>
                @endforeach
            </div>
        @endif

        <div class="text-sm space-y-1">
            <p><span class="font-semibold">Nama:</span> {{ $peserta->nama_lengkap }}</p>
            <p><span class="font-semibold">NIM:</span> {{ $peserta->nim }}</p>
            <p><span class="font-semibold">Prodi:</span> {{ $peserta->prodi }}</p>
        </div>

        <div class="text-sm">
            <label class="block mb-1">
                Unggah KRS/KTM (JPG, PNG, atau PDF, maksimal 2 MB)
                @if ($peserta->file_krs_ktm) <span class="text-xs">(opsional, sudah ada file sebelumnya)</span> @endif
            </label>
            <input type="file" name="file_krs_ktm" class="w-full border rounded-lg px-3 py-2 bg-white">
            @if ($peserta->file_krs_ktm)
                <a href="{{ asset('storage/' . $peserta->file_krs_ktm) }}" target="_blank" class="text-xs underline">Lihat file saat ini</a>
            @endif
        </div>

        <div class="text-sm">
            <label class="block mb-1">Keterangan (opsional)</label>
            <textarea name="keterangan" rows="3" class="w-full border rounded-lg px-3 py-2">{{ old('keterangan') }}</textarea>
        </div>

        <button class="w-full bg-[#7a2a1f] text-white rounded-lg py-2 hover:opacity-90">Kirim Pendaftaran</button>
    </form>
</div>
@endsection