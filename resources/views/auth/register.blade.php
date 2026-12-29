<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title id="pageTitle">Daftar | PNL FEST</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F3E9] min-h-screen flex flex-col">

    <!-- BANNER ATAS -->
    <section class="w-full">
        <div class="w-full overflow-hidden">
            <img src="{{ asset('images/banner.png') }}" alt="PNL Fest Banner" class="w-full h-auto object-contain block">
        </div>
    </section>

    <!-- KOTAK FORM PENDAFTARAN -->
    <div class="flex-grow flex items-center justify-center px-6 py-10">
        <div class="w-full max-w-xl bg-[#F8F3E9] border border-[#5C1D18]/20 rounded-[40px] p-10 md:p-14 pb-12 shadow-sm">
            
            <!-- Logo PNL Fest -->
            <div class="text-center mb-6 flex justify-center">
                <img src="{{ asset('images/logo.png') }}" alt="Logo PNL Fest" class="h-14 w-auto object-contain">
            </div>

            @if($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-700 text-xs rounded-lg text-center font-serif">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
<form action="{{ route('register.post') }}" method="POST">
    @csrf
    
    <!-- Hidden Input untuk Role (Dinamis dari controller compact('role')) -->
    <input type="hidden" name="role" value="{{ $role }}">

    <!-- Nama Lengkap -->
    <div class="mb-4">
        <label class="block font-serif text-xs font-bold text-[#5C1D18] mb-2">Nama Lengkap</label>
        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" placeholder="Masukkan Nama Lengkap" required 
               class="w-full bg-[#FAF3DC]/70 border border-[#5C1D18]/10 rounded-full px-6 py-3.5 text-xs text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#5C1D18]/40">
    </div>

    <!-- NIM (Wajib sesuai validasi controller) -->
    <div class="mb-4">
        <label class="block font-serif text-xs font-bold text-[#5C1D18] mb-2">NIM</label>
        <input type="text" name="nim" value="{{ old('nim') }}" placeholder="Masukkan NIM" required 
               class="w-full bg-[#FAF3DC]/70 border border-[#5C1D18]/10 rounded-full px-6 py-3.5 text-xs text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#5C1D18]/40">
    </div>

    <!-- Program Studi (Wajib sesuai validasi controller) -->
    <div class="mb-4">
        <label class="block font-serif text-xs font-bold text-[#5C1D18] mb-2">Program Studi</label>
        <input type="text" name="prodi" value="{{ old('prodi') }}" placeholder="Masukkan Program Studi" required 
               class="w-full bg-[#FAF3DC]/70 border border-[#5C1D18]/10 rounded-full px-6 py-3.5 text-xs text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#5C1D18]/40">
    </div>

    <!-- Username -->
    <div class="mb-4">
        <label class="block font-serif text-xs font-bold text-[#5C1D18] mb-2">Username</label>
        <input type="text" name="username" value="{{ old('username') }}" placeholder="Masukkan Username" required 
               class="w-full bg-[#FAF3DC]/70 border border-[#5C1D18]/10 rounded-full px-6 py-3.5 text-xs text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#5C1D18]/40">
    </div>

    <!-- Email -->
    <div class="mb-4">
        <label class="block font-serif text-xs font-bold text-[#5C1D18] mb-2">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan Email Aktif" required 
               class="w-full bg-[#FAF3DC]/70 border border-[#5C1D18]/10 rounded-full px-6 py-3.5 text-xs text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#5C1D18]/40">
    </div>

    <!-- Password -->
    <div class="mb-4">
        <label class="block font-serif text-xs font-bold text-[#5C1D18] mb-2">Password</label>
        <input type="password" name="password" placeholder="Minimal 8 karakter" required 
               class="w-full bg-[#FAF3DC]/70 border border-[#5C1D18]/10 rounded-full px-6 py-3.5 text-xs text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#5C1D18]/40">
    </div>

    <!-- Konfirmasi Password -->
    <div class="mb-6">
        <label class="block font-serif text-xs font-bold text-[#5C1D18] mb-2">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" placeholder="Ulangi Password" required 
               class="w-full bg-[#FAF3DC]/70 border border-[#5C1D18]/10 rounded-full px-6 py-3.5 text-xs text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#5C1D18]/40">
    </div>

    <!-- Tombol Daftar -->
    <div class="mb-4">
        <button type="submit" class="w-full bg-[#EAA44F] hover:opacity-90 active:scale-95 text-white font-serif font-bold text-sm py-3.5 rounded-full shadow-md transition-all duration-200">
            Daftar Sekarang
        </button>
    </div>

</form>

            <!-- Sudah Punya Akun? Masuk -->
            <div class="text-center">
                <p class="font-serif text-xs text-gray-600">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-[#1B4D3E] font-bold hover:underline ml-1">Masuk di sini</a>
                </p>
            </div>

        </div>
    </div>

    <!-- VANILLA JS UNTUK MENANGKAP PARAMETER ROLE PADA PENDAFTARAN -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const urlParams = new URLSearchParams(window.location.search);
            const role = urlParams.get('role');

            if (role) {
                const roleInput = document.getElementById('roleInput');
                if (roleInput) roleInput.value = role;

                const title = document.getElementById('pageTitle');
                const formattedRole = role.charAt(0).toUpperCase() + role.slice(1);
                
                if (title) title.textContent = "Daftar (" + formattedRole + ") | PNL FEST";
            }
        });
    </script>

</body>
</html>