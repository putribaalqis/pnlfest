<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PNL FEST')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head><script>
    (function () {
        const prefetched = new Set();

        function prefetchUrl(url) {
            if (!url || prefetched.has(url)) return;
            try {
                const target = new URL(url, window.location.origin);
                if (target.origin !== window.location.origin) return;
                if (target.pathname === window.location.pathname && target.search === window.location.search) return;

                prefetched.add(url);
                const link = document.createElement('link');
                link.rel = 'prefetch';
                link.href = target.href;
                link.as = 'document';
                document.head.appendChild(link);
            } catch (_) {}
        }

        document.addEventListener('mouseover', function (e) {
            const anchor = e.target.closest('a[href]');
            if (!anchor) return;
            if (anchor.hasAttribute('download') || anchor.target === '_blank') return;
            const href = anchor.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')) return;
            prefetchUrl(anchor.href);
        }, { passive: true });

        document.addEventListener('touchstart', function (e) {
            const anchor = e.target.closest('a[href]');
            if (!anchor || anchor.hasAttribute('download') || anchor.target === '_blank') return;
            prefetchUrl(anchor.href);
        }, { passive: true });
    })();
</script>
<body class="bg-[#FFF1DE] flex flex-col min-h-screen opacity-0 animate-[fadeIn_0.4s_ease-in-out_forwards]" x-data="{ isLoading: false }">

    <div x-show="isLoading"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[9999] flex flex-col items-center justify-center bg-[#FFF1DE]/90 backdrop-blur-sm"
         style="display: none;">
        <div class="flex flex-col items-center space-y-4">
            <img src="{{ asset('images/logo.png') }}" alt="Loading PNL FEST" class="h-16 w-auto object-contain animate-bounce">
            <p class="font-serif text-sm font-bold text-[#72231C] tracking-widest animate-pulse">MEMUAT...</p>
        </div>
    </div>

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    @php
        $menu = [
            ['Beranda', 'beranda', ['beranda']],
            ['Jelajahi', 'jelajahi', ['jelajahi', 'event.*']],
            ['Tentang', 'tentang', ['tentang']],
            ['Hubungi Kami', 'hubungi', ['hubungi']],
        ];
    @endphp

    <header class="w-full bg-[#FFF1DE]/90 backdrop-blur-md sticky top-0 z-50 py-4 px-6 transition-all duration-300 border-b border-[#72231C]/5">
        <div class="max-w-7xl mx-auto flex items-center justify-between">

            <a href="{{ route('beranda') }}" class="flex-shrink-0 group">
                @if (file_exists(public_path('images/logo.png')))
                    <img src="{{ asset('images/logo.png') }}" alt="PNL FEST" class="h-10 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
                @else
                    <span class="font-serif text-2xl font-bold text-[#72231C] transition-transform duration-300 group-hover:scale-105">PNL FEST</span>
                @endif
            </a>

            <nav class="hidden md:flex items-center bg-[#F3E5D5] px-8 py-2.5 rounded-full shadow-sm border border-[#72231C]/10 gap-8">
                @foreach ($menu as [$nama, $rute, $pola])
                    <a href="{{ route($rute) }}" class="font-serif text-sm font-semibold transition-all duration-200 relative py-1 {{ request()->routeIs(...$pola) ? 'text-[#72231C] underline underline-offset-4' : 'text-[#72231C]/70 hover:text-[#72231C] hover:scale-105' }}">
                        {{ $nama }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center space-x-3">
                @auth
                    @php
                        $rawRole = Auth::user()->role->nama_role
                            ?? (is_string(Auth::user()->role) ? Auth::user()->role : 'peserta');
                        $roleName = strtolower(trim((string) $rawRole));

                        $roleConfig = match ($roleName) {
                            'admin' => [
                                'dashboard_url'   => route('admin.event.pending'),
                                'dashboard_label' => 'Kelola & Verifikasi Event',
                                'quick_label'     => 'Verifikasi Event',
                                'quick_url'       => route('admin.event.pending'),
                                'quick_class'     => 'bg-[#EAA44F] text-white',
                                'extra_label'     => 'Event Menunggu ACC',
                                'extra_url'       => route('admin.event.pending', ['status' => 'pending']),
                            ],
                            'panitia' => [
                                'dashboard_url'   => route('panitia.dashboard'),
                                'dashboard_label' => 'Dashboard Panitia',
                                'quick_label'     => '+ Buat Event',
                                'quick_url'       => route('panitia.event.create'),
                                'quick_class'     => 'bg-[#EAA44F] text-white',
                                'extra_label'     => '+ Buat Event Baru',
                                'extra_url'       => route('panitia.event.create'),
                            ],
                            default => [
                                'dashboard_url'   => route('peserta.dashboard'),
                                'dashboard_label' => 'Dashboard Peserta',
                                'quick_label'     => 'Riwayat Daftar',
                                'quick_url'       => route('pendaftaran.riwayat'),
                                'quick_class'     => 'bg-[#F3E5D5] text-[#72231C] border border-[#72231C]/20',
                                'extra_label'     => 'Riwayat Pendaftaran',
                                'extra_url'       => route('pendaftaran.riwayat'),
                            ],
                        };
                    @endphp

                    <a href="{{ $roleConfig['quick_url'] }}"
                       class="hidden sm:inline-flex items-center gap-1.5 {{ $roleConfig['quick_class'] }} px-4 py-2 rounded-full font-serif text-xs font-bold shadow-sm hover:opacity-95 transition-all">
                        {{ $roleConfig['quick_label'] }}
                    </a>

                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false" class="flex items-center gap-3 bg-[#065245] text-[#FAF3DC] px-4 py-2 rounded-full shadow-sm hover:opacity-95 transition-all focus:outline-none cursor-pointer">
                            <span class="w-7 h-7 bg-[#FAF3DC] text-[#065245] rounded-full flex items-center justify-center text-xs font-bold shadow-inner">
                                {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                            </span>
                            <span class="font-serif text-xs font-bold hidden sm:inline">
                                {{ Auth::user()->username }}
                            </span>
                            <svg class="w-3 h-3 text-[#FAF3DC]/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <div x-show="open"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-3 w-60 bg-[#FAF3DC] border border-[#5C1D18]/10 rounded-2xl shadow-xl py-2 z-50 hidden"
                             :class="{ 'hidden': !open }">

                            <div class="px-4 py-3 border-b border-[#5C1D18]/10">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-bold text-[#5C1D18] truncate">{{ Auth::user()->username }}</p>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#065245]/10 text-[#065245] uppercase">
                                        {{ $roleName }}
                                    </span>
                                </div>
                                <p class="text-[10px] text-gray-500 truncate mt-0.5">{{ Auth::user()->email }}</p>
                            </div>

                            <a href="{{ $roleConfig['dashboard_url'] }}" class="flex items-center gap-3 px-4 py-2.5 text-xs font-serif font-bold text-[#065245] hover:bg-[#065245]/10 transition-all">
                                {{ $roleConfig['dashboard_label'] }}
                            </a>

                            <a href="{{ $roleConfig['extra_url'] }}" class="flex items-center gap-3 px-4 py-2.5 text-xs font-serif font-bold text-[#065245] hover:bg-[#065245]/10 transition-all">
                                {{ $roleConfig['extra_label'] }}
                            </a>

                            <div class="pt-2 border-t border-[#5C1D18]/10 mt-1">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center gap-3 px-4 py-2.5 text-xs font-serif font-bold text-red-600 hover:bg-red-50 transition-all cursor-pointer">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('pilih.role') }}" class="font-serif text-xs font-bold text-[#1B4D3E] border border-[#1B4D3E] px-6 py-2.5 rounded-full hover:bg-[#1B4D3E]/10 transition-all duration-200">
                        Masuk
                    </a>
                    <a href="{{ route('pilih.role.daftar') }}" class="font-serif text-xs font-bold text-white bg-[#EAA44F] px-6 py-2.5 rounded-full shadow-sm hover:opacity-90 transition-all duration-200">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>

        <div class="flex md:hidden justify-center items-center gap-5 mt-3 bg-[#F3E5D5] py-2 px-4 rounded-full shadow-sm overflow-x-auto">
            @foreach ($menu as [$nama, $rute, $pola])
                <a href="{{ route($rute) }}" class="font-serif text-xs font-semibold whitespace-nowrap transition-colors duration-200 {{ request()->routeIs(...$pola) ? 'text-[#72231C] underline' : 'text-[#72231C]/80 hover:text-[#72231C]' }}">
                    {{ $nama }}
                </a>
            @endforeach
        </div>
    </header>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="w-full bg-[#5C1D18] text-[#F1E7C9] py-12 px-8 md:px-16 mt-auto">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-start gap-10">
            <div class="flex-shrink-0 group">
                <a href="{{ route('beranda') }}" class="inline-block">
                    <img src="{{ asset('images/logo.png') }}" alt="PNL FEST Logo" class="h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
                </a>
            </div>
            <div class="flex flex-wrap justify-start gap-12 sm:gap-20 font-serif text-sm flex-grow md:px-6">
                <div>
                    <p class="font-bold text-white mb-3 text-sm">Tentang Kami</p>
                    <a href="{{ route('hubungi') }}" class="block hover:underline text-[#F1E7C9]/80 hover:text-white text-xs transition-colors duration-200">Hubungi Kami</a>
                </div>
                <div>
                    <p class="font-bold text-white mb-3 text-sm">Informasi</p>
                    <ul class="space-y-1.5 text-xs text-[#F1E7C9]/80">
                        <li><a href="#" class="hover:underline hover:text-white transition-colors duration-200">Syarat & Ketentuan</a></li>
                        <li><a href="#" class="hover:underline hover:text-white transition-colors duration-200">Kebijakan dan Privasi</a></li>
                        <li><a href="#" class="hover:underline hover:text-white transition-colors duration-200">FAQ</a></li>
                    </ul>
                </div>
                <div>
                    <p class="font-bold text-white mb-3 text-sm">Kategori</p>
                    <ul class="space-y-1.5 text-xs text-[#F1E7C9]/80">
                        <li><a href="{{ route('jelajahi') }}" class="hover:underline hover:text-white transition-colors duration-200">Seni</a></li>
                        <li><a href="{{ route('jelajahi') }}" class="hover:underline hover:text-white transition-colors duration-200">Talkshow</a></li>
                        <li><a href="{{ route('jelajahi') }}" class="hover:underline hover:text-white transition-colors duration-200">Olahraga</a></li>
                        <li><a href="{{ route('jelajahi') }}" class="hover:underline hover:text-white transition-colors duration-200">Pameran</a></li>
                    </ul>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="https://whatsapp.com" target="_blank" class="w-8 h-8 rounded-full border border-[#F1E7C9]/40 flex items-center justify-center text-white hover:bg-white hover:text-[#5C1D18] active:scale-95 transition-all duration-200" title="WhatsApp">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                </a>
                <a href="mailto:pnlfest@gmail.com" class="w-8 h-8 rounded-full border border-[#F1E7C9]/40 flex items-center justify-center text-white hover:bg-white hover:text-[#5C1D18] active:scale-95 transition-all duration-200" title="Email">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M0 3v18h24v-18h-24zm6.623 7.929l-4.623 3.57v-6.6l4.623 3.03zm.742.556l4.635 3.042 4.635-3.042 5.365 4.515h-20l5.365-4.515zm10.015-1.029l4.622-3.03v6.6l-4.622-3.57z"/></svg>
                </a>
                <a href="https://instagram.com" target="_blank" class="w-8 h-8 rounded-full border border-[#F1E7C9]/40 flex items-center justify-center text-white hover:bg-white hover:text-[#5C1D18] active:scale-95 transition-all duration-200" title="Instagram">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                </a>
                <a href="https://tiktok.com" target="_blank" class="w-8 h-8 rounded-full border border-[#F1E7C9]/40 flex items-center justify-center text-white hover:bg-white hover:text-[#5C1D18] active:scale-95 transition-all duration-200" title="TikTok">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>
                </a>
                <a href="https://twitter.com" target="_blank" class="w-8 h-8 rounded-full border border-[#F1E7C9]/40 flex items-center justify-center text-white hover:bg-white hover:text-[#5C1D18] active:scale-95 transition-all duration-200" title="X">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
            </div>
        </div>
    </footer>

</body>
</html>