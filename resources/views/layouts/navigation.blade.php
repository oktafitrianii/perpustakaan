
@php
    $user = Auth::user();
    $role = $user->role ?? '';

    $dashboardRoute = match ($role) {
        'admin' => 'admin.dashboard',
        'anggota' => 'anggota.dashboard',
        'pimpinan' => 'pimpinan.dashboard',
        default => 'dashboard',
    };

       $menus = match ($role) {
        'admin' => [
            ['label' => 'Dashboard', 'icon' => '⌂', 'route' => 'admin.dashboard'],
            ['label' => 'Data Buku', 'icon' => '▤', 'route' => 'admin.buku.index'],
            ['label' => 'Kategori Buku', 'icon' => '▦', 'route' => 'admin.kategori.index'],
            ['label' => 'Data Anggota', 'icon' => '♙', 'route' => 'admin.anggota.index'],
            ['label' => 'Peminjaman', 'icon' => '⇄', 'route' => 'admin.peminjaman.index'],
            ['label' => 'Pengembalian', 'icon' => '↩', 'route' => 'admin.pengembalian.index'],
            ['label' => 'Penggantian Buku', 'icon' => '▣', 'route' => 'admin.penggantian.index'],
            ['label' => 'Denda', 'icon' => '◎', 'route' => 'admin.denda.index'],
            ['label' => 'Pembayaran', 'icon' => '▤', 'route' => 'admin.pembayaran.index'],
            ['label' => 'Notifikasi', 'icon' => '♢', 'route' => 'admin.notifikasi.index'],
            ['label' => 'Aktivitas', 'icon' => '◷', 'route' => 'admin.aktivitas.index'],
            ['label' => 'Laporan', 'icon' => '▥', 'route' => 'admin.laporan.index'],
        ],

        'anggota' => [
            ['label' => 'Dashboard', 'icon' => '⌂', 'route' => 'anggota.dashboard'],
            ['label' => 'Katalog Buku', 'icon' => '▤', 'route' => 'anggota.katalog.index'],
            ['label' => 'Keranjang', 'icon' => '▣', 'route' => 'anggota.keranjang.index'],
            ['label' => 'Peminjaman Saya', 'icon' => '⇄', 'route' => 'anggota.peminjaman.index'],
            ['label' => 'Riwayat Peminjaman', 'icon' => '◷', 'route' => 'anggota.riwayat.index'],
            ['label' => 'Penggantian Buku', 'icon' => '▣', 'route' => 'anggota.penggantian.index'],
            ['label' => 'Denda Saya', 'icon' => '◎', 'route' => 'anggota.denda.index'],
            ['label' => 'Notifikasi', 'icon' => '♢', 'route' => 'anggota.notifikasi.index'],
        ],

        'pimpinan' => [
            ['label' => 'Dashboard', 'icon' => '⌂', 'route' => 'pimpinan.dashboard'],
            ['label' => 'Statistik Perpustakaan', 'icon' => '▥', 'route' => 'pimpinan.statistik.index'],
            ['label' => 'Laporan Peminjaman', 'icon' => '▤', 'route' => 'pimpinan.laporan.peminjaman'],
            ['label' => 'Laporan Pengembalian', 'icon' => '↩', 'route' => 'pimpinan.laporan.pengembalian'],
            ['label' => 'Laporan Denda', 'icon' => '◎', 'route' => 'pimpinan.laporan.denda'],
            ['label' => 'Laporan', 'icon' => '▥', 'route' => 'pimpinan.laporan.index'],
        ],

        default => [],
    };
        
@endphp

<nav x-data="{ mobileOpen: false }">

    {{-- HEADER KHUSUS MOBILE --}}
    <div class="fixed inset-x-0 top-0 z-[60] flex h-[62px] items-center justify-between border-b border-white/10 bg-[#10264d] px-4 shadow-lg md:hidden">

        <div class="flex items-center gap-3">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#e3bd68] text-lg font-extrabold text-[#10264d]">
                L
            </div>

            <div>
                <p class="text-sm font-extrabold tracking-wider text-white">
                    LIBRARY
                </p>
                <p class="text-[9px] tracking-wider text-[#f5dfa1]">
                    UNIVERSITAS PRABUMULIH
                </p>
            </div>
        </div>

        <button type="button"
                @click="mobileOpen = !mobileOpen"
                class="flex h-10 w-10 items-center justify-center rounded-xl border border-white/15 text-xl text-white transition hover:bg-white/10"
                :aria-expanded="mobileOpen.toString()"
                aria-label="Buka menu navigasi">

            <span x-show="!mobileOpen">☰</span>
            <span x-show="mobileOpen" x-cloak>✕</span>
        </button>
    </div>

    {{-- OVERLAY MOBILE --}}
    <div x-show="mobileOpen"
         x-cloak
         x-transition.opacity
         @click="mobileOpen = false"
         class="fixed inset-0 z-[65] bg-[#07152d]/65 backdrop-blur-sm md:hidden">
    </div>

    {{-- SIDEBAR --}}
    <aside
        class="fixed left-0 top-0 z-[70] flex h-screen w-[260px] flex-col overflow-hidden bg-[#10264d] text-white shadow-2xl transition-transform duration-300 ease-in-out md:translate-x-0"
        :class="mobileOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">

        {{-- BRAND --}}
        <div class="relative border-b border-white/10 px-5 py-6">

            <div class="absolute right-0 top-0 h-24 w-24 rounded-full bg-[#e3bd68]/10 blur-2xl"></div>

            <a href="{{ Route::has($dashboardRoute) ? route($dashboardRoute) : url('/') }}"
               @click="mobileOpen = false"
               class="relative flex items-center gap-3">

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-[#f5dfa1]/50 bg-gradient-to-br from-[#f5dfa1] to-[#d5aa51] text-2xl font-extrabold text-[#10264d] shadow-lg">
                    L
                </div>

                <div class="min-w-0">
                    <h2 class="text-[16px] font-extrabold tracking-[2px] text-white">
                        LIBRARY
                    </h2>
                    <p class="mt-1 text-[9px] font-semibold tracking-[1.2px] text-[#f5dfa1]">
                        UNIVERSITAS PRABUMULIH
                    </p>
                    <p class="mt-1 text-[10px] text-blue-200/70">
                        Digital Library System
                    </p>
                </div>
            </a>
        </div>

        {{-- LABEL MENU --}}
        <div class="px-5 pb-3 pt-6">
            <div class="flex items-center gap-2">
                <span class="h-[2px] w-5 rounded-full bg-[#e3bd68]"></span>
                <p class="text-[10px] font-bold uppercase tracking-[2px] text-[#e3bd68]">
                    Menu Utama
                </p>
            </div>
        </div>

        {{-- DAFTAR MENU --}}
        <div class="flex-1 space-y-1 overflow-y-auto px-3 pb-4">

            @foreach ($menus as $menu)

                @php
                    $exists = Route::has($menu['route']);

                    $activePattern = str_ends_with($menu['route'], '.index')
                        ? substr($menu['route'], 0, -6) . '.*'
                        : $menu['route'];

                    $active = $exists && (
                        request()->routeIs($menu['route']) ||
                        request()->routeIs($activePattern)
                    );
                @endphp

                @if ($exists)

                    <a href="{{ route($menu['route']) }}"
                       @click="mobileOpen = false"
                       class="group relative flex min-h-[46px] items-center gap-3 overflow-hidden rounded-xl px-4 py-3 text-[13px] font-semibold transition-all duration-200
                       {{ $active
                            ? 'bg-gradient-to-r from-[#f5dfa1] to-[#dfbb70] text-[#10264d] shadow-lg'
                            : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">

                        @if ($active)
                            <span class="absolute bottom-2 left-0 top-2 w-[4px] rounded-r-full bg-[#a77a2c]"></span>
                        @endif

                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-[18px]
                            {{ $active
                                ? 'bg-[#10264d]/10 text-[#10264d]'
                                : 'bg-white/5 text-[#e3bd68] group-hover:bg-white/10' }}">
                            {{ $menu['icon'] }}
                        </span>

                        <span class="min-w-0 flex-1">
                            {{ $menu['label'] }}
                        </span>

                        @if ($active)
                            <span class="text-sm font-bold">›</span>
                        @endif
                    </a>

                @else

                    <div class="flex min-h-[46px] cursor-not-allowed items-center gap-3 rounded-xl px-4 py-3 text-[13px] font-medium text-blue-100/40"
                         title="Menu belum tersedia">

                        <span class="flex h-7 w-7 items-center justify-center text-lg text-[#e3bd68]/50">
                            {{ $menu['icon'] }}
                        </span>

                        <span>{{ $menu['label'] }}</span>
                    </div>

                @endif

            @endforeach

        </div>

        {{-- PROFIL PENGGUNA --}}
        <div class="border-t border-white/10 bg-[#0b1d3b]/60 p-4">

            <div class="mb-3 rounded-xl border border-white/10 bg-white/[0.06] p-3">

                <div class="flex items-center gap-3">

                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-2 border-[#f5dfa1] bg-gradient-to-br from-[#f5dfa1] to-[#c99d48] text-base font-extrabold text-[#10264d]">
                        {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[13px] font-bold text-white">
                            {{ $user->name ?? 'Pengguna' }}
                        </p>

                        <div class="mt-1 flex items-center gap-1.5">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#e3bd68]"></span>
                            <p class="text-[10px] capitalize text-blue-200">
                                {{ $role }}
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            {{-- PROFIL --}}
            @if (Route::has('profile.edit'))
                <a href="{{ route('profile.edit') }}"
                   @click="mobileOpen = false"
                   class="mb-1 flex items-center gap-3 rounded-lg px-3 py-2.5 text-[12px] font-medium text-blue-100 transition hover:bg-white/10 hover:text-white">

                    <span class="text-base text-[#e3bd68]">⚙</span>
                    Profil Saya
                </a>
            @endif

            {{-- LOGOUT --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-[12px] font-semibold text-red-200 transition hover:bg-red-500/10 hover:text-red-100">

                    <span class="text-base">↪</span>
                    Keluar
                </button>
            </form>

            <div class="mt-4 border-t border-white/10 pt-3 text-center">
                <p class="text-[9px] leading-relaxed text-blue-200/50">
                    © {{ date('Y') }} Perpustakaan Digital
                    <br>
                    Universitas Prabumulih
                </p>
            </div>

        </div>
    </aside>

</nav>
