@extends('layouts.app')

@section('title', 'Tentang Kami | PNL FEST')

@section('content')

    <!-- Bagian Utama Halaman Tentang -->
    <section class="w-full bg-[#FFF1DE] min-h-screen py-12 px-6 lg:px-16">
        <div class="max-w-7xl mx-auto">
            
            <!-- Judul Utama -->
            <div class="text-center mb-10">
                <h1 class="font-serif text-3xl md:text-5xl font-bold tracking-wider text-[#72231C]">
                    YOUR EVENT PARTNER
                </h1>
            </div>

            <!-- Banner Ilustrasi -->
            <div class="w-full mb-12 overflow-hidden rounded-2xl shadow-sm">
                <img src="{{ asset('images/pnl.png') }}" alt="PNL Fest Banner" class="w-full h-auto object-cover max-h-96">
            </div>

            <!-- Konten Dua Kolom (Teks Penjelasan & Statistik) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-start">
                
                <!-- Kolom Kiri: Deskripsi (2 Span) -->
                <div class="lg:col-span-2 space-y-6 font-serif text-[#72231C] text-sm md:text-base leading-relaxed">
                    <p>
                        PNL Fest merupakan website yang dibuat khusus untuk menampilkan berbagai acara dan kegiatan yang diselenggarakan di Politeknik Negeri Lhokseumawe. Melalui website ini, mahasiswa, dosen, maupun masyarakat dapat menemukan informasi mengenai berbagai acara yang sedang atau akan berlangsung di lingkungan PNL.
                    </p>
                    <p>
                        Selain menampilkan informasi acara, PNL Fest juga memudahkan pengguna untuk mendaftarkan diri sebagai peserta melalui website. Informasi seperti nama acara, waktu, lokasi, deskripsi, serta pendaftaran dapat diakses dengan lebih mudah dalam satu platform.
                    </p>
                    <p>
                        Dengan adanya PNL Fest, diharapkan proses penyebaran informasi dan pendaftaran acara di lingkungan Politeknik Negeri Lhokseumawe menjadi lebih praktis, terorganisir, dan mudah diakses oleh seluruh pengguna.
                    </p>
                </div>

                <!-- Kolom Kanan: Statistik (Events, Participants, Organizers) -->
                <div class="flex flex-col space-y-8 bg-white/50 p-8 rounded-3xl border border-[#72231C]/20 shadow-sm">
                    <div>
                        <h3 class="font-serif text-4xl md:text-5xl font-bold text-[#72231C]">800++</h3>
                        <p class="font-serif text-gray-600 text-sm md:text-base">Events</p>
                    </div>
                    <div>
                        <h3 class="font-serif text-4xl md:text-5xl font-bold text-[#72231C]">1000++</h3>
                        <p class="font-serif text-gray-600 text-sm md:text-base">Participants</p>
                    </div>
                    <div>
                        <h3 class="font-serif text-4xl md:text-5xl font-bold text-[#72231C]">60++</h3>
                        <p class="font-serif text-gray-600 text-sm md:text-base">Organizers</p>
                    </div>
                </div>

            </div>

        </div>
    </section>

@endsection