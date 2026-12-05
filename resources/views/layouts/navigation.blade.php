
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
['label' => 'Denda & Pembayaran', 'icon' => '◎', 'route' => 'admin.denda.index'],
            ['label' => 'Laporan', 'icon' => '▥', 'route' => 'admin.laporan.index'],
        ],
        'anggota' => [
            ['label' => 'Dashboard', 'icon' => '⌂', 'route' => 'anggota.dashboard'],
            ['label' => 'Katalog Buku', 'icon' => '▤', 'route' => 'anggota.katalog.index'],
            ['label' => 'Keranjang', 'icon' => '▣', 'route' => 'anggota.keranjang.index'],
            ['label' => 'Peminjaman Saya', 'icon' => '⇄', 'route' => 'anggota.peminjaman.index'],
            ['label' => 'Riwayat Peminjaman', 'icon' => '◷', 'route' => 'anggota.riwayat.index'],
            ['label' => 'Denda Saya', 'icon' => '◎', 'route' => 'anggota.denda.index'],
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

<nav class="fixed left-0 top-0 z-50 flex h-screen w-[260px] flex-col bg-[#101d3a] text-white shadow-xl"
     x-data="{ mobileOpen: false }">

    <button type="button"
            @click="mobileOpen = !mobileOpen"
            class="fixed left-4 top-4 z-[60] flex h-10 w-10 items-center justify-center rounded-lg bg-[#101d3a] text-white shadow-lg md:hidden">
        <span class="text-xl">☰</span>
    </button>

    <div class="fixed inset-0 z-40 bg-black/50 md:hidden"
         x-show="mobileOpen"
         @click="mobileOpen = false"
         x-cloak>
    </div>

    <div class="fixed left-0 top-0 z-50 flex h-screen w-[260px] flex-col bg-[#101d3a] transition-transform duration-300 md:translate-x-0"
         :class="mobileOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">

        <div class="border-b border-white/10 px-6 py-6">
            <a href="{{ Route::has($dashboardRoute) ? route($dashboardRoute) : url('/') }}"
               class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#d8bd83] text-xl font-bold text-[#101d3a]">
                    L
                </div>

                <div>
                    <div class="text-sm font-extrabold tracking-[2px]">LIBRARY</div>
                    <div class="mt-1 text-[10px] tracking-wide text-blue-200">
                        UNIVERSITAS PRABUMULIH
                    </div>
                </div>
            </a>
        </div>

        <div class="px-5 pb-3 pt-6">
            <p class="text-[10px] font-bold uppercase tracking-[2px] text-blue-300">
                Menu Utama
            </p>
        </div>

        <div class="flex-1 space-y-1 overflow-y-auto px-3">
            @foreach ($menus as $menu)
                @php
                    $exists = Route::has($menu['route']);
                    $active = $exists && request()->routeIs($menu['route']);
                @endphp

                @if ($exists)
                    <a href="{{ route($menu['route']) }}"
                       @click="mobileOpen = false"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                       {{ $active ? 'bg-[#d8bd83] text-[#101d3a] shadow-md' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                        <span class="w-6 text-center text-lg">{{ $menu['icon'] }}</span>
                        <span>{{ $menu['label'] }}</span>
                    </a>
                @else
                    <div class="flex cursor-not-allowed items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-blue-100/50"
                         title="Menu belum tersedia">
                        <span class="w-6 text-center text-lg">{{ $menu['icon'] }}</span>
                        <span>{{ $menu['label'] }}</span>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="border-t border-white/10 p-4">
            <div class="mb-4 flex items-center gap-3 rounded-xl bg-white/5 p-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#d8bd83] font-bold text-[#101d3a]">
                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-white">
                        {{ $user->name }}
                    </p>
                    <p class="text-xs capitalize text-blue-200">
                        {{ $role }}
                    </p>
                </div>
            </div>

            <a href="{{ route('profile.edit') }}"
               class="mb-1 flex items-center gap-3 rounded-lg px-4 py-2.5 text-sm text-blue-100 transition hover:bg-white/10">
                <span>⚙</span>
                Profil Saya
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="flex w-full items-center gap-3 rounded-lg px-4 py-2.5 text-left text-sm text-red-200 transition hover:bg-red-500/10">
                    <span>↪</span>
                    Keluar
                </button>
            </form>
        </div>

        <div class="px-5 pb-4 text-center text-[10px] text-blue-300/60">
            © {{ date('Y') }} Perpustakaan Universitas Prabumulih
        </div>
    </div>
</nav>
