@extends('layouts.app')

@section('title', 'Kelola & Verifikasi Event | Admin PNL Fest')

@section('content')
@php
    $listEvent = $semuaEvent ?? ($eventsPending ?? collect());
    $filterAktif = $statusFilter ?? 'semua';
@endphp

<div class="max-w-7xl mx-auto px-6 py-10 min-h-[80vh]">
    @if (session('success'))
        <div class="mb-6 p-3.5 rounded-2xl bg-emerald-100 text-emerald-800 text-xs font-semibold border border-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    <div id="adminJsAlert" class="hidden mb-6 p-3.5 rounded-2xl text-xs font-semibold border"></div>

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif text-2xl font-bold text-[#5C1D18]">Kelola & Verifikasi Event</h1>
            <p class="text-xs text-gray-600 mt-1">
                Lihat seluruh event yang masuk dan setujui event agar tampil di halaman Beranda serta Jelajahi.
            </p>
        </div>

        <!-- Filter Status -->
        <div class="flex items-center gap-2 flex-wrap">
            @foreach ([
                'semua'     => 'Semua (' . ($counts['semua'] ?? $listEvent->count()) . ')',
                'pending'   => 'Pending (' . ($counts['pending'] ?? 0) . ')',
                'disetujui' => 'Disetujui (' . ($counts['disetujui'] ?? 0) . ')',
                'ditolak'   => 'Ditolak (' . ($counts['ditolak'] ?? 0) . ')',
            ] as $key => $label)
                <a href="{{ route('admin.event.pending', ['status' => $key]) }}"
                   class="px-4 py-2 rounded-full text-xs font-serif font-bold border transition {{ $filterAktif === $key ? 'bg-[#065245] text-[#FAF3DC] border-[#065245]' : 'bg-white text-[#5C1D18] border-[#5C1D18]/20 hover:bg-[#FAF3DC]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Search Bar Instan (Vanilla JS) -->
    <div class="mb-6">
        <div class="relative max-w-md">
            <input type="text" id="searchAdminEvent"
                   placeholder="Cari nama event, penyelenggara, atau lokasi..."
                   class="w-full pl-4 pr-10 py-2.5 bg-white border border-[#5C1D18]/20 rounded-full text-xs font-serif text-gray-700 shadow-xs focus:outline-none focus:border-[#065245]">
            <button type="button" id="clearSearchBtn"
                    class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400 hover:text-gray-700 cursor-pointer">
                ✕
            </button>
        </div>
    </div>

    <div id="adminEventList">
        @forelse ($listEvent as $item)
            @php
                $status = $item->status ?? 'pending';
                $badgeClass = match ($status) {
                    'disetujui' => 'bg-emerald-100 text-emerald-800',
                    'ditolak'   => 'bg-red-100 text-red-700',
                    default     => 'bg-amber-100 text-amber-800',
                };
                $labelStatus = match ($status) {
                    'disetujui' => 'Disetujui',
                    'ditolak'   => 'Ditolak',
                    default     => 'Menunggu Persetujuan',
                };
                $penyelenggara = $item->penyelenggara?->nama_instansi
                    ?? $item->panitia?->first()?->nama_instansi
                    ?? $item->panitia?->first()?->nama_panitia
                    ?? 'Panitia Event';
                $kategoriNama = $item->kategori->nama_kategori ?? 'Umum';
                $searchText = strtolower($item->nama_event . ' ' . $penyelenggara . ' ' . $kategoriNama . ' ' . ($item->lokasi ?? ''));
            @endphp

            <div class="admin-event-card bg-white rounded-3xl p-5 mb-4 border border-gray-200 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4 transition-all"
                 data-search="{{ $searchText }}"
                 data-status="{{ $status }}">
                <div class="flex items-center gap-4 min-w-0">
                    <img src="{{ $item->poster ? asset('storage/' . $item->poster) : asset('images/pnl.png') }}"
                         alt="{{ $item->nama_event }}"
                         class="w-20 h-20 rounded-2xl object-cover shrink-0 border border-gray-200 bg-gray-50">

                    <div class="min-w-0 space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h2 class="font-serif font-bold text-base text-[#5C1D18] truncate">
                                {{ $item->nama_event }}
                            </h2>
                            <span class="status-badge px-3 py-0.5 rounded-full text-[11px] font-bold {{ $badgeClass }}">
                                {{ $labelStatus }}
                            </span>
                        </div>

                        <p class="text-xs text-gray-600">
                            Penyelenggara: <strong class="text-gray-800">{{ $penyelenggara }}</strong>
                            • Kategori: <strong class="text-gray-800">{{ $kategoriNama }}</strong>
                        </p>

                        <p class="text-xs text-gray-500">
                            📅 {{ $item->tanggal_mulai }}
                            @if (!empty($item->tanggal_selesai))
                                s/d {{ $item->tanggal_selesai }}
                            @endif
                            • 📍 {{ $item->lokasi }}
                            • Cabang: {{ ($item->cabangLombas ?? collect())->count() }}
                        </p>
                    </div>
                </div>

                <!-- Tombol Aksi Setujui / Tolak / Detail -->
                <div class="action-buttons flex items-center gap-2 flex-wrap shrink-0">
                    <a href="{{ route('event.show', $item->getKey()) }}"
                       class="px-4 py-2 rounded-full text-xs font-bold border border-[#5C1D18] text-[#5C1D18] hover:bg-[#5C1D18] hover:text-white transition">
                        Detail
                    </a>

                    <form action="{{ route('admin.event.setujui', $item->getKey()) }}"
                          method="POST"
                          class="js-verifikasi-form {{ $status === 'disetujui' ? 'hidden' : '' }}"
                          data-action="setujui"
                          data-event-name="{{ $item->nama_event }}">
                        @csrf
                        <button type="submit"
                                class="px-5 py-2 rounded-full text-xs font-bold bg-[#065245] text-[#FAF3DC] hover:opacity-90 transition cursor-pointer">
                            ✓ Setujui Event
                        </button>
                    </form>

                    <form action="{{ route('admin.event.tolak', $item->getKey()) }}"
                          method="POST"
                          class="js-verifikasi-form {{ $status === 'ditolak' ? 'hidden' : '' }}"
                          data-action="tolak"
                          data-event-name="{{ $item->nama_event }}">
                        @csrf
                        <button type="submit"
                                class="px-5 py-2 rounded-full text-xs font-bold bg-red-600 text-white hover:bg-red-700 transition cursor-pointer">
                            ✕ Tolak
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-3xl p-10 text-center border border-gray-200 text-sm text-gray-500">
                Belum ada data event untuk ditampilkan.
            </div>
        @endforelse
    </div>

    <div id="emptySearchState" class="hidden bg-white rounded-3xl p-10 text-center border border-gray-200 text-sm text-gray-500">
        Tidak ada event yang cocok dengan kata kunci pencarian.
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const searchInput = document.getElementById("searchAdminEvent");
        const clearBtn = document.getElementById("clearSearchBtn");
        const cards = Array.from(document.querySelectorAll(".admin-event-card"));
        const emptySearch = document.getElementById("emptySearchState");
        const alertBox = document.getElementById("adminJsAlert");

        function showAlert(message, type = "success") {
            if (!alertBox) return;
            alertBox.className = "mb-6 p-3.5 rounded-2xl text-xs font-semibold border " + (
                type === "success"
                    ? "bg-emerald-100 text-emerald-800 border-emerald-300"
                    : "bg-red-100 text-red-700 border-red-300"
            );
            alertBox.textContent = message;
            alertBox.classList.remove("hidden");
            alertBox.scrollIntoView({ behavior: "smooth", block: "nearest" });
        }

        function filterCards() {
            const keyword = (searchInput ? searchInput.value : "").trim().toLowerCase();
            let visibleCount = 0;

            if (clearBtn) {
                clearBtn.classList.toggle("hidden", keyword.length === 0);
            }

            cards.forEach((card) => {
                const haystack = card.getAttribute("data-search") || "";
                const match = keyword === "" || haystack.includes(keyword);
                card.classList.toggle("hidden", !match);
                if (match) visibleCount++;
            });

            if (emptySearch && cards.length > 0) {
                emptySearch.classList.toggle("hidden", visibleCount > 0);
            }
        }

        if (searchInput) {
            searchInput.addEventListener("input", filterCards);
        }

        if (clearBtn && searchInput) {
            clearBtn.addEventListener("click", function () {
                searchInput.value = "";
                filterCards();
                searchInput.focus();
            });
        }

        // Submit Setujui / Tolak dengan Fetch + update badge instan
        document.querySelectorAll(".js-verifikasi-form").forEach((form) => {
            form.addEventListener("submit", async function (e) {
                e.preventDefault();

                const actionType = form.getAttribute("data-action");
                const eventName = form.getAttribute("data-event-name") || "Event";
                const confirmText = actionType === "setujui"
                    ? `Setujui event "${eventName}" agar tampil ke publik?`
                    : `Tolak event "${eventName}"?`;

                if (!window.confirm(confirmText)) {
                    return;
                }

                const submitBtn = form.querySelector("button[type='submit']");
                const card = form.closest(".admin-event-card");
                const badge = card ? card.querySelector(".status-badge") : null;
                const approveForm = card ? card.querySelector("form[data-action='setujui']") : null;
                const rejectForm = card ? card.querySelector("form[data-action='tolak']") : null;

                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.classList.add("opacity-60");
                }

                try {
                    const formData = new FormData(form);
                    const response = await fetch(form.action, {
                        method: "POST",
                        headers: {
                            "X-Requested-With": "XMLHttpRequest",
                            "Accept": "application/json, text/html",
                        },
                        body: formData,
                    });

                    if (!response.ok) {
                        throw new Error("Gagal memproses verifikasi event.");
                    }

                    const newStatus = actionType === "setujui" ? "disetujui" : "ditolak";
                    if (card) card.setAttribute("data-status", newStatus);

                    if (badge) {
                        badge.className = "status-badge px-3 py-0.5 rounded-full text-[11px] font-bold " + (
                            newStatus === "disetujui"
                                ? "bg-emerald-100 text-emerald-800"
                                : "bg-red-100 text-red-700"
                        );
                        badge.textContent = newStatus === "disetujui" ? "Disetujui" : "Ditolak";
                    }

                    if (approveForm) {
                        approveForm.classList.toggle("hidden", newStatus === "disetujui");
                    }
                    if (rejectForm) {
                        rejectForm.classList.toggle("hidden", newStatus === "ditolak");
                    }

                    showAlert(
                        newStatus === "disetujui"
                            ? `Event "${eventName}" berhasil disetujui dan sudah tampil ke publik!`
                            : `Event "${eventName}" telah ditolak.`
                    );
                } catch (err) {
                    // Fallback submit normal bila fetch gagal
                    form.submit();
                } finally {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.classList.remove("opacity-60");
                    }
                }
            });
        });
    });
</script>
@endsection