<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laundry App') }} — @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100 text-gray-800">
    <div class="min-h-screen flex">
        <aside class="w-64 shrink-0 bg-slate-800 text-white hidden md:flex md:flex-col">
            <div class="px-5 py-5 border-b border-slate-700">
                <div class="text-lg font-bold">Laundry App</div>
                <div class="text-xs text-slate-400 mt-1">Sistem Manajemen Laundry</div>
            </div>
            <nav class="flex-1 p-3 space-y-1 text-sm">
                <a href="{{ route('dashboard') }}" class="block rounded px-3 py-2 {{ request()->routeIs('dashboard') ? 'bg-slate-700 text-white' : 'text-slate-300 hover:bg-slate-700' }}">Dashboard</a>
                <div class="pt-4 pb-1 px-3 text-xs uppercase tracking-wide text-slate-400">Kasir</div>
                <a href="{{ route('orders.index') }}" class="block rounded px-3 py-2 {{ request()->routeIs('orders.index') ? 'bg-slate-700 text-white' : 'text-slate-300 hover:bg-slate-700' }}">Daftar Order</a>
                <a href="{{ route('orders.create') }}" class="block rounded px-3 py-2 {{ request()->routeIs('orders.create') ? 'bg-slate-700 text-white' : 'text-slate-300 hover:bg-slate-700' }}">Buat Order Baru</a>
                <a href="{{ route('cash-sessions.index') }}" class="block rounded px-3 py-2 {{ request()->routeIs('cash-sessions.*') ? 'bg-slate-700 text-white' : 'text-slate-300 hover:bg-slate-700' }}">Sesi Kas</a>
                <div class="px-3 pt-4 pb-1 text-xs uppercase tracking-wide text-slate-400">
                    Laporan
                </div>
                <a href="{{ route('reports.index') }}"
                    class="block px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('reports.*') ? 'bg-slate-700' : '' }}">
                    Laporan
                </a>
                <div class="pt-4 pb-1 px-3 text-xs uppercase tracking-wide text-slate-400">Produksi</div>
                <a href="{{ route('production.index') }}" class="block rounded px-3 py-2 {{ request()->routeIs('production.*') ? 'bg-slate-700 text-white' : 'text-slate-300 hover:bg-slate-700' }}">Papan Produksi</a>
                @php($role = auth()->user()->role?->name)
                @if (in_array($role, ['owner', 'admin_cabang', 'kasir'], true))
                <div class="pt-4 pb-1 px-3 text-xs uppercase tracking-wide text-slate-400">Master Data</div>
                @if (in_array($role, ['owner', 'admin_cabang'], true))
                @foreach ([['Kategori Layanan', 'service-categories.index', 'service-categories.*'], ['Layanan', 'services.index', 'services.*'], ['Harga Cabang', 'branch-prices.index', 'branch-prices.*'], ['Metode Pembayaran', 'payment-methods.index', 'payment-methods.*']] as [$label, $route, $pattern])
                <a href="{{ route($route) }}" class="block rounded px-3 py-2 {{ request()->routeIs($pattern) ? 'bg-slate-700 text-white' : 'text-slate-300 hover:bg-slate-700' }}">{{ $label }}</a>
                @endforeach
                @endif
                <a href="{{ route('customers.index') }}" class="block rounded px-3 py-2 {{ request()->routeIs('customers.*') ? 'bg-slate-700 text-white' : 'text-slate-300 hover:bg-slate-700' }}">Pelanggan</a>
                @endif
                <div class="pt-4 pb-1 px-3 text-xs uppercase tracking-wide text-slate-400">Modul Berikutnya</div>
                @foreach (['Laporan', 'Pengaturan'] as $menu)
                <span class="block rounded px-3 py-2 text-slate-400">{{ $menu }}</span>
                @endforeach
            </nav>
            <div class="p-4 border-t border-slate-700 text-xs text-slate-400">
                Pertemuan 1 — Fondasi Aplikasi
            </div>
        </aside>

        <div class="flex-1 min-w-0">
            <header class="bg-white border-b shadow-sm px-4 sm:px-6 py-3">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="font-semibold">Dashboard</div>
                    <div class="flex items-center gap-3 text-sm">
                        <span class="text-gray-500">Cabang aktif:</span>
                        @include('partials.branch-selector')
                        <span class="hidden sm:inline text-gray-700">{{ auth()->user()->name }}</span>
                        <span class="hidden sm:inline rounded bg-slate-100 px-2 py-1 text-xs">{{ auth()->user()->role?->name ?? '-' }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-red-600 hover:underline">Logout</button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="p-4 sm:p-6">
                @if (session('success'))
                <div class="mb-4 rounded border border-green-300 bg-green-50 p-3 text-sm text-green-800">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                <div class="mb-4 rounded border border-red-300 bg-red-50 p-3 text-sm text-red-800">{{ session('error') }}</div>
                @endif
                @hasSection('content')
                @yield('content')
                @else
                {{ $slot }}
                @endif
            </main>
        </div>
    </div>
</body>

</html>