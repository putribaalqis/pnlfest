@extends('layouts.app')

@section('title', 'Hubungi Kami | PNL FEST')

@section('content')

    <!-- Header Banner Ilustrasi -->
    <section class="w-full bg-[#FFF1DE] pb-6">
        <div class="max-w-7xl mx-auto px-4 pt-4">
            <div class="w-full overflow-hidden rounded-2xl shadow-sm">
                <img src="{{ asset('images/pnl.png') }}" alt="PNL Fest Banner" class="w-full h-auto object-cover max-h-96">
            </div>
        </div>
    </section>

    <!-- Bagian Utama Hubungi Kami -->
    <section class="w-full bg-[#FFF1DE] min-h-screen py-12 px-6 lg:px-16">
        <div class="max-w-7xl mx-auto">
            
            <!-- Judul Utama -->
            <div class="mb-10">
                <h1 class="font-serif text-3xl md:text-5xl font-bold tracking-wider text-[#72231C]">
                    Hubungi Kami
                </h1>
            </div>

            <!-- Konten Dua Kolom (Info Kontak & Formulir Pesan) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
                
                <!-- Kolom Kiri: Teks Deskripsi & Detail Kontak -->
                <div class="space-y-8 font-serif text-[#72231C]">
                    <p class="text-sm md:text-base leading-relaxed">
                        Jika Anda memiliki pertanyaan seputar PNL Fest atau mengalami kendala saat pendaftaran peserta dan Event, silakan hubungi kami melalui kontak yang tersedia. Tim kami siap membantu Anda sebaik mungkin.
                    </p>

                    <!-- Daftar Info Kontak -->
                    <div class="space-y-4 text-sm md:text-base">
                        <div class="flex items-start gap-3">
                            <span class="text-lg">📍</span>
                            <p>Asrama Putri Politeknik Negeri Lhokseumawe</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-lg">📞</span>
                            <p>+62 821-3767-6220</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-lg">✉️</span>
                            <p>pnlfest@gmail.com</p>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Formulir Sesuai Desain Figma -->
                <div class="bg-[#FFF8EE] p-8 md:p-10 rounded-[2.5rem] border border-[#72231C]/15 shadow-sm">
                    <form action="#" method="POST" class="space-y-5 font-serif text-sm">
                        @csrf
                        
                        <!-- Nama Lengkap -->
                        <div>
                            <label class="block text-[#72231C] font-bold mb-2">Nama Lengkap</label>
                            <input type="text" class="w-full bg-[#F2E5D5] border-none rounded-full px-5 py-3.5 text-[#72231C] focus:ring-2 focus:ring-[#72231C] outline-none shadow-inner">
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-[#72231C] font-bold mb-2">Email</label>
                            <input type="email" class="w-full bg-[#F2E5D5] border-none rounded-full px-5 py-3.5 text-[#72231C] focus:ring-2 focus:ring-[#72231C] outline-none shadow-inner">
                        </div>

                        <!-- Subject -->
                        <div>
                            <label class="block text-[#72231C] font-bold mb-2">Subject</label>
                            <input type="text" class="w-full bg-[#F2E5D5] border-none rounded-full px-5 py-3.5 text-[#72231C] focus:ring-2 focus:ring-[#72231C] outline-none shadow-inner">
                        </div>

                        <!-- Pesan -->
                        <div>
                            <label class="block text-[#72231C] font-bold mb-2">Pesan</label>
                            <textarea rows="5" class="w-full bg-[#F2E5D5] border-none rounded-[1.5rem] px-5 py-3.5 text-[#72231C] focus:ring-2 focus:ring-[#72231C] outline-none resize-none shadow-inner"></textarea>
                        </div>

                        <!-- Tombol Kirim Pesan -->
                        <!-- Tombol Kirim Pesan (Warna Kuning) -->
                        <div class="text-center pt-4">
                            <button type="submit" class="bg-[#EAA44F] text-[#F1E7C9] font-bold px-12 py-3.5 rounded-full hover:bg-[#e4d8bc] transition-colors shadow-md">
                                Kirim Pesan
                            </button>
                        </div>
                    </form>
                </div>

            </div>

        </div>
    </section>

@endsection