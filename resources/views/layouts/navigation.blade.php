@php
    $user = Auth::user();
    $role = $user?->role?->name;
    $roleLabel = $user?->role?->label ?? ucfirst($role ?? '');
    $isMasterActive = request()->routeIs('admin.categories.*', 'admin.products.*', 'admin.suppliers.*');
    $isHomeActive = request()->routeIs('home', 'dashboard');
@endphp

<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-[#e3e2d8] bg-[#f8f7f2]/90 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            <!-- Left: Brand + Links -->
            <div class="flex items-center gap-6">
                <a href="{{ auth()->check() ? route('dashboard') : route('home') }}"
                   class="flex shrink-0 items-center gap-2.5 text-xl font-bold tracking-tight text-[#3a8562]">
                    <span class="flex w-8 h-8 items-center justify-center rounded-lg bg-[#3a8562] text-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                        </svg>
                    </span>
                    <span>ExoticVault</span>
                </a>

                <!-- Desktop Navigation Links -->
                <div class="hidden items-center gap-1 lg:flex">
                    @guest
                        <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                            Beranda
                        </x-nav-link>
                        <x-nav-link :href="route('catalog.index')" :active="request()->routeIs('catalog.*')">
                            Katalog
                        </x-nav-link>
                    @else
                        @if ($role === 'admin')
                            <x-nav-link :href="route('dashboard')" :active="$isHomeActive">
                                Beranda
                            </x-nav-link>

                            <!-- Dropdown Master Data -->
                            <div class="relative inline-flex items-center">
                                <x-dropdown align="left" width="48">
                                    <x-slot name="trigger">
                                        <button type="button"
                                            class="inline-flex items-center gap-1 whitespace-nowrap rounded-full px-3.5 py-2 text-sm font-medium transition-colors focus:outline-none {{ $isMasterActive ? 'bg-white text-[#15261d] shadow-sm border border-[#e3e2d8]' : 'text-[#55655c] hover:text-[#15261d] hover:bg-white/60' }}">
                                            <span>Master Data</span>
                                            <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </x-slot>

                                    <x-slot name="content">
                                        <x-dropdown-link :href="route('admin.categories.index')">Kategori</x-dropdown-link>
                                        <x-dropdown-link :href="route('admin.products.index')">Produk</x-dropdown-link>
                                        <x-dropdown-link :href="route('admin.suppliers.index')">Supplier</x-dropdown-link>
                                    </x-slot>
                                </x-dropdown>
                            </div>

                            <x-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')">
                                Pesanan
                            </x-nav-link>
                            <x-nav-link :href="route('admin.restocks.index')" :active="request()->routeIs('admin.restocks.*')">
                                Restock
                            </x-nav-link>
                            <x-nav-link :href="route('admin.shipments.index')" :active="request()->routeIs('admin.shipments.*')">
                                Pengiriman
                            </x-nav-link>
                            <x-nav-link :href="route('admin.warranty-claims.index')" :active="request()->routeIs('admin.warranty-claims.*')">
                                Garansi
                            </x-nav-link>
                            <x-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                                Laporan
                            </x-nav-link>

                        @elseif ($role === 'customer')
                            <x-nav-link :href="route('dashboard')" :active="$isHomeActive">
                                Beranda
                            </x-nav-link>
                            <x-nav-link :href="route('catalog.index')" :active="request()->routeIs('catalog.*')">
                                Katalog
                            </x-nav-link>
                            <x-nav-link :href="route('customer.orders.index')" :active="request()->routeIs('customer.orders.*')">
                                Pesanan Saya
                            </x-nav-link>
                            <x-nav-link :href="route('customer.warranty-claims.index')" :active="request()->routeIs('customer.warranty-claims.*')">
                                Klaim Garansi
                            </x-nav-link>

                        @elseif ($role === 'courier')
                            <x-nav-link :href="route('dashboard')" :active="$isHomeActive">
                                Beranda
                            </x-nav-link>
                            <x-nav-link :href="route('courier.deliveries.index')" :active="request()->routeIs('courier.deliveries.*')">
                                Tugas Pengiriman
                            </x-nav-link>
                        @endif
                    @endguest
                </div>
            </div>

            <!-- Right: Auth Buttons or User Dropdown -->
            <div class="hidden items-center gap-2 lg:flex">
                @guest
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center rounded-full border border-[#e3e2d8] bg-white px-4 py-2 text-sm font-medium text-[#15261d] transition-colors hover:border-[#3a8562]">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center rounded-full bg-[#3a8562] px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-[#317253]">
                        Sign Up
                    </a>
                @else
                    @if ($roleLabel)
                        <span class="rounded-full bg-[#2eb85c]/15 px-3 py-1 text-xs font-medium text-[#3a8562]">
                            {{ $roleLabel }}
                        </span>
                    @endif

                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button type="button"
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#e3e2d8] bg-white px-3.5 py-2 text-sm font-medium text-[#15261d] transition-colors hover:border-[#3a8562] focus:outline-none">
                                <span class="max-w-[140px] truncate">{{ $user->name }}</span>
                                <svg class="h-4 w-4 fill-current text-[#55655c]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endguest
            </div>

            <!-- Hamburger (Mobile / Tablet) -->
            <div class="flex items-center lg:hidden">
                <button @click="open = ! open" type="button"
                    class="inline-flex items-center justify-center rounded-xl border border-[#e3e2d8] bg-white p-2 text-[#55655c] hover:border-[#3a8562] hover:text-[#15261d] focus:outline-none">
                    <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-[#e3e2d8] bg-[#f8f7f2] lg:hidden">
        <div class="space-y-1 px-4 pb-3 pt-2">
            @guest
                <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                    Beranda
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('catalog.index')" :active="request()->routeIs('catalog.*')">
                    Katalog
                </x-responsive-nav-link>
                <div class="flex gap-2 pt-3">
                    <a href="{{ route('login') }}"
                       class="flex-1 rounded-full border border-[#e3e2d8] bg-white px-4 py-2 text-center text-sm font-medium text-[#15261d]">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="flex-1 rounded-full bg-[#3a8562] px-4 py-2 text-center text-sm font-medium text-white">
                        Sign Up
                    </a>
                </div>
            @else
                <x-responsive-nav-link :href="route('dashboard')" :active="$isHomeActive">
                    Beranda
                </x-responsive-nav-link>

                @if ($role === 'admin')
                    <div class="px-3 pt-3 pb-1 text-xs font-semibold uppercase tracking-wider text-[#55655c]">Master Data</div>
                    <x-responsive-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">Kategori</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')">Produk</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.suppliers.index')" :active="request()->routeIs('admin.suppliers.*')">Supplier</x-responsive-nav-link>

                    <div class="px-3 pt-3 pb-1 text-xs font-semibold uppercase tracking-wider text-[#55655c]">Operasional</div>
                    <x-responsive-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')">Pesanan</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.restocks.index')" :active="request()->routeIs('admin.restocks.*')">Restock</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.shipments.index')" :active="request()->routeIs('admin.shipments.*')">Pengiriman</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.warranty-claims.index')" :active="request()->routeIs('admin.warranty-claims.*')">Garansi</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">Laporan</x-responsive-nav-link>
                @elseif ($role === 'customer')
                    <x-responsive-nav-link :href="route('catalog.index')" :active="request()->routeIs('catalog.*')">Katalog</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('customer.orders.index')" :active="request()->routeIs('customer.orders.*')">Pesanan Saya</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('customer.warranty-claims.index')" :active="request()->routeIs('customer.warranty-claims.*')">Klaim Garansi</x-responsive-nav-link>
                @elseif ($role === 'courier')
                    <x-responsive-nav-link :href="route('courier.deliveries.index')" :active="request()->routeIs('courier.deliveries.*')">Tugas Pengiriman</x-responsive-nav-link>
                @endif

                <div class="mt-3 border-t border-[#e3e2d8] pt-3">
                    <div class="px-3 pb-2">
                        <div class="text-sm font-semibold text-[#15261d]">{{ $user->name }}</div>
                        <div class="text-xs text-[#55655c]">{{ $user->email }} · {{ $roleLabel }}</div>
                    </div>
                    <x-responsive-nav-link :href="route('profile.edit')">Profile</x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            Log Out
                        </x-responsive-nav-link>
                    </form>
                </div>
            @endguest
        </div>
    </div>
</nav>
