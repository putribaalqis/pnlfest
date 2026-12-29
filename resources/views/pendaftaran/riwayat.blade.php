@extends('layouts.app')

@section('title', 'Riwayat Pendaftaran | PNL FEST')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10">
    <h1 class="font-serif text-3xl font-bold mb-6">Riwayat Pendaftaran</h1>

    @if (session('sukses'))
        <p class="text-sm text-green-700 bg-green-50 p-3 rounded mb-4">{{ session('sukses') }}</p>
    @endif

    @if ($pendaftaran->isEmpty())
        <p class="text-center py-12">
            Kamu belum mendaftar lomba apa pun.
            <a href="{{ route('jelajahi') }}" class="underline">Jelajahi event</a>
        </p>
    @else
        <div class="overflow-x-auto bg-white rounded-2xl shadow">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#fbeecb]">
                    <tr>
                        <th class="px-4 py-3">Event</th>
                        <th class="px-4 py-3">Cabang Lomba</th>
                        <th class="px-4 py-3">Tanggal Daftar</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pendaftaran as $p)
                        <tr class="border-t">
                            <td class="px-4 py-3">{{ $p->cabangLomba->event->nama_event }}</td>
                            <td class="px-4 py-3">{{ $p->cabangLomba->nama_cabang }}</td>
                            <td class="px-4 py-3">{{ \Carbon\Carbon::parse($p->tanggal_daftar)->translatedFormat('d F Y') }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-block rounded-full px-3 py-0.5 text-xs bg-[#fbeecb]">{{ ucfirst($p->status_pendaftaran) }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection