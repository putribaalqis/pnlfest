<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title id="pageTitle">Masuk | PNL FEST</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<!-- Modal Lupa Password -->
<div id="modalLupaPassword" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300">
    <div id="modalLupaKonten" class="bg-[#F8F3E9] border border-[#5C1D18]/25 rounded-3xl p-7 max-w-md w-full mx-4 shadow-2xl transform scale-95 transition-transform duration-300">
        <h3 class="font-serif text-lg font-bold text-[#5C1D18] mb-2 text-center">
            Lupa Password
        </h3>
        <p class="text-xs text-gray-600 leading-relaxed mb-5 text-center">
            Silakan hubungi admin atau panitia PNL Fest untuk reset password akunmu.
        </p>

        <button type="button" id="tutupModalLupa"
                class="w-full bg-[#1B4D3E] text-white font-serif font-bold text-xs py-3 rounded-full hover:opacity-90 active:scale-95 transition-all cursor-pointer">
            Tutup
        </button>
    </div>
</div>


<body class="bg-[#F8F3E9] min-h-screen flex flex-col opacity-0 animate-[fadeIn_0.5s_ease-in-out_forwards]"
      x-data="{ isLoading: false }"
      @beforeunload.window="isLoading = true">

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <!-- LOADING SCREEN OVERLAY -->
    <div x-show="isLoading"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[9999] flex flex-col items-center justify-center bg-[#F8F3E9]/90 backdrop-blur-sm"
         style="display: none;">
        <div class="flex flex-col items-center space-y-3">
            <img src="{{ asset('images/pnl.png') }}" alt="Loading" class="h-14 w-auto object-contain animate-bounce">
            <p class="font-serif text-xs font-bold text-[#5C1D18] tracking-widest animate-pulse">MEMUAT...</p>
        </div>
    </div>

    <!-- 1. BANNER ATAS -->
    <section class="w-full">
        <div class="w-full overflow-hidden">
            <img src="{{ asset('images/banner.png') }}" alt="PNL Fest Banner" class="w-full h-auto object-contain block">
        </div>
    </section>

    <!-- 2. KOTAK FORM LOGIN BERBINGKAI -->
    <div class="flex-grow flex items-center justify-center px-6 py-10">
        <div class="w-full max-w-xl bg-[#F8F3E9] border border-[#5C1D18]/20 rounded-[40px] p-10 md:p-14 pb-12 shadow-sm transition-all duration-300 hover:shadow-md">

            <!-- Logo PNL Fest -->
            <div class="text-center mb-6 flex justify-center">
                <img src="{{ asset('images/logo.png') }}" alt="Logo PNL Fest" class="h-14 w-auto object-contain">
            </div>

            @if(session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-700 text-xs rounded-full text-center font-serif">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <!-- HANYA SATU INPUT HIDDEN UNTUK ROLE -->
                <input type="hidden" id="roleInput" name="role" value="">

                <!-- Input Username / Email -->
                <div class="mb-5">
                    <label class="block font-serif text-xs font-bold text-[#5C1D18] mb-2">Username atau Email</label>
                    <input type="text" name="email" value="{{ old('email') }}" placeholder="Masukkan Username/Email Anda" required
                           class="w-full bg-[#FAF3DC]/70 border border-[#5C1D18]/10 rounded-full px-6 py-3.5 text-xs text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#5C1D18]/40 transition-all duration-200">
                </div>

                <!-- Input Password -->
                <div class="mb-2">
                    <label class="block font-serif text-xs font-bold text-[#5C1D18] mb-2">Password</label>
                    <input type="password" name="password" placeholder="Masukkan Password" required
                           class="w-full bg-[#FAF3DC]/70 border border-[#5C1D18]/10 rounded-full px-6 py-3.5 text-xs text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#5C1D18]/40 transition-all duration-200">
                </div>

               <div class="text-right mb-8">
    <a href="{{ route('password.request') }}"
       class="relative z-10 cursor-pointer font-serif text-[11px] text-[#D9534F] hover:underline hover:opacity-80 transition-all">
        Lupa Password?
    </a>
</div>

                <!-- Tombol Masuk Utama -->
                <div class="mb-4">
                    <button type="submit" class="w-full bg-[#EAA44F] hover:opacity-90 active:scale-95 text-white font-serif font-bold text-sm py-3.5 rounded-full shadow-md transition-all duration-200">
                        Masuk
                    </button>
                </div>

            </form>

            <!-- Belum Punya Akun? Daftar -->
            <div class="text-center mb-2">
                <p class="font-serif text-xs text-gray-600">
                    Belum punya akun?
                    <a id="daftarSekarangLink" href="{{ route('register') }}" class="text-[#1B4D3E] font-bold hover:underline ml-1">Daftar Sekarang</a>
                </p>
            </div>

        </div>
    </div>

    <!-- VANILLA JS UNTUK MENANGKAP PARAMETER ROLE -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const urlParams = new URLSearchParams(window.location.search);
            const rawRole = urlParams.get("role");
            const role = rawRole ? rawRole.toLowerCase().trim() : "";

            const roleInput = document.getElementById("roleInput");
            const title = document.getElementById("pageTitle");
            const daftarLink = document.getElementById("daftarSekarangLink");

            if (role) {
                if (roleInput) {
                    roleInput.value = role;
                }

                const formattedRole = role.charAt(0).toUpperCase() + role.slice(1);
                if (title) {
                    title.textContent = "Masuk (" + formattedRole + ") | PNL FEST";
                }
            }

            if (daftarLink) {
                const currentHref = daftarLink.getAttribute("href") || "/register";
                const registerUrl = new URL(currentHref, window.location.origin);

                const targetRole = role === "peserta" ? "peserta" : "panitia";
                registerUrl.searchParams.set("role", targetRole);

                daftarLink.setAttribute("href", registerUrl.toString());
            }
        });
    </script>

</body>
</html>