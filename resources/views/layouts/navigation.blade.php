@php
    $user = Auth::user();
    $role = $user?->role?->name;
    $roleLabel = $user?->role?->label ?? ucfirst($role ?? '');
    $isMasterActive = request()->routeIs('admin.categories.*', 'admin.products.*', 'admin.suppliers.*');
@endphp

<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <x-application-logo class="block h-9 w-auto fill-current text-emerald-700" />
                        <span class="font-bold text-gray-800 tracking-tight hidden lg:inline">ExoticVault</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-5 sm:-my-px sm:ms-8 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if ($role === 'admin')
                        <!-- Dropdown Master Data -->
                        <div class="inline-flex items-center">
                            <x-dropdown align="left" width="48">
                                <x-slot name="trigger">
                                    <button type="button"
                                        class="inline-flex items-center h-16 px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out focus:outline-none {{ $isMasterActive ? 'border-indigo-400 text-gray-900 focus:border-indigo-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:text-gray-700 focus:border-gray-300' }}">
                                        <span>Master Data</span>
                                        <svg class="ms-1 fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <x-dropdown-link :href="route('admin.categories.index')">
                                        Kategori
                                    </x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.products.index')">
                                        Produk
                                    </x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.suppliers.index')">
                                        Supplier
                                    </x-dropdown-link>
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
                        <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                            Katalog
                        </x-nav-link>

                        <x-nav-link :href="route('customer.orders.index')" :active="request()->routeIs('customer.orders.*')">
                            Pesanan Saya
                        </x-nav-link>

                        <x-nav-link :href="route('customer.warranty-claims.index')" :active="request()->routeIs('customer.warranty-claims.*')">
                            Klaim Garansi
                        </x-nav-link>

                    @elseif ($role === 'courier')
                        <x-nav-link :href="route('courier.deliveries.index')" :active="request()->routeIs('courier.deliveries.*')">
                            Tugas Pengiriman
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-2">
                @if ($roleLabel)
                    <span class="px-2.5 py-0.5 text-xs font-medium rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
                        {{ $roleLabel }}
                    </span>
                @endif

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ $user->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if ($role === 'admin')
                <div class="px-4 pt-2 pb-1 text-xs font-semibold uppercase text-gray-400">Master Data</div>
                <x-responsive-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                    Kategori
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')">
                    Produk
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.suppliers.index')" :active="request()->routeIs('admin.suppliers.*')">
                    Supplier
                </x-responsive-nav-link>

                <div class="px-4 pt-2 pb-1 text-xs font-semibold uppercase text-gray-400">Operasional</div>
                <x-responsive-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')">
                    Pesanan
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.restocks.index')" :active="request()->routeIs('admin.restocks.*')">
                    Restock
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.shipments.index')" :active="request()->routeIs('admin.shipments.*')">
                    Pengiriman
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.warranty-claims.index')" :active="request()->routeIs('admin.warranty-claims.*')">
                    Garansi
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                    Laporan
                </x-responsive-nav-link>

            @elseif ($role === 'customer')
                <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                    Katalog
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('customer.orders.index')" :active="request()->routeIs('customer.orders.*')">
                    Pesanan Saya
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('customer.warranty-claims.index')" :active="request()->routeIs('customer.warranty-claims.*')">
                    Klaim Garansi
                </x-responsive-nav-link>

            @elseif ($role === 'courier')
                <x-responsive-nav-link :href="route('courier.deliveries.index')" :active="request()->routeIs('courier.deliveries.*')">
                    Tugas Pengiriman
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ $user->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ $user->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
