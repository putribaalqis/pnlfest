@extends('layouts.app')

@section('title', 'Verifikasi Event Pending | Admin PNL Fest')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10 min-h-[70vh]">
    <div class="mb-8">
        <h1 class="font-serif text-3xl font-bold text-[#5C1D18]">Verifikasi Pengajuan Event</h1>
        <p class="text-sm text-gray-600">Daftar event yang diajukan oleh panitia dan menunggu persetujuan pusat.</p>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($events->isEmpty())
        <div class="bg-white p-12 rounded-3xl border border-gray-200 text-center space-y-3">
            <p class="text-gray-500 font-medium">Tidak ada event yang menunggu verifikasi saat ini.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($events as $event)
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-200 flex flex-col justify-between space-y-4">
                    <div>
                        @if($event->poster)
                            <img src="{{ asset('storage/' . $event->poster) }}" alt="Poster" class="w-full h-40 object-cover rounded-2xl mb-4">
                        @endif
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full">Pending</span>
                        <h3 class="font-serif text-xl font-bold text-[#5C1D18] mt-2">{{ $event->nama_event }}</h3>
                        <p class="text-xs text-gray-500 mt-1">🗓️ Mulai: {{ $event->tanggal_mulai }}</p>
                        <p class="text-xs text-gray-500">📍 Lokasi: {{ $event->lokasi }}</p>
                        <p class="text-sm text-gray-700 mt-3 line-clamp-3">{{ $event->deskripsi }}</p>
                    </div>

                    <!-- Tombol Aksi Setujui / Tolak -->
                    <div class="flex items-center space-x-3 pt-4 border-t border-gray-100">
                        <form action="{{ route('admin.event.setujui', $event->id_event) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-serif text-xs font-bold py-2.5 rounded-full transition-all">
                                Setujui
                            </button>
                        </form>

                        <form action="{{ route('admin.event.tolak', $event->id_event) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-serif text-xs font-bold py-2.5 rounded-full transition-all">
                                Tolak
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection