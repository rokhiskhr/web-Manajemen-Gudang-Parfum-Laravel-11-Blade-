<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gudang Parfum')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-900">
    <div class="min-h-screen flex">

        {{-- Sidebar --}}
        <aside class="w-64 bg-white shadow-xl hidden md:block border-r border-gray-100">
            <div class="p-6 border-b border-gray-50 text-center">
                <h1 class="text-xl font-black text-indigo-600 tracking-tight">GUDANG PARFUM</h1>
                <p class="text-[10px] text-gray-400 uppercase tracking-widest mt-1">Management System</p>
            </div>

            <nav class="p-4 space-y-1 text-sm">
                @auth
                {{-- Role: Administrator --}}
                @if(auth()->user()->level === 'administrator')
                <div class="text-[10px] font-bold text-gray-400 px-3 py-2 uppercase tracking-widest">Menu Admin</div>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-indigo-50 transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-600 font-bold' : '' }}">
                    <i class="fas fa-home w-5"></i> Dashboard
                </a>
                <a href="{{ route('admin.order.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-indigo-50 transition {{ request()->routeIs('admin.order.*') ? 'bg-indigo-50 text-indigo-600 font-bold' : '' }}">
                    <i class="fas fa-shopping-cart w-5"></i> Kelola Order
                </a>
                {{-- Menu: Master Produk --}}
                <a href="{{ route('admin.produk.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-indigo-50 transition {{ request()->routeIs('admin.produk.*') ? 'bg-indigo-50 text-indigo-600 font-bold' : '' }}">
                    <i class="fas fa-tags w-5"></i> Master Produk
                </a>
                <a href="{{ route('master.material.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-indigo-50 transition {{ request()->routeIs('master.material.*') ? 'bg-indigo-50 text-indigo-600 font-bold' : '' }}">
                    <i class="fas fa-box w-5"></i> Master Material
                </a>
                <a href="{{ route('admin.supplier.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-indigo-50 transition {{ request()->routeIs('admin.supplier.*') ? 'bg-indigo-50 text-indigo-600 font-bold' : '' }}">
                    <i class="fas fa-truck-loading w-5"></i> Master Supplier
                </a>
                <a href="{{ route('admin.customer.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-indigo-50 transition {{ request()->routeIs('admin.customer.*') ? 'bg-indigo-50 text-indigo-600 font-bold' : '' }}">
                    <i class="fas fa-users w-5"></i> Master Customer
                </a>

                {{-- Role: Gudang --}}
                @elseif(auth()->user()->level === 'gudang')
                <div class="text-[10px] font-bold text-gray-400 px-3 py-2 uppercase tracking-widest">Menu Gudang</div>
                <a href="{{ route('gudang.dashboard') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-indigo-50 transition {{ request()->routeIs('gudang.dashboard') ? 'bg-indigo-50 text-indigo-600 font-bold' : '' }}">
                    <i class="fas fa-warehouse w-5"></i> Dashboard
                </a>
                <a href="{{ route('gudang.bahan_masuk.material.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-indigo-50 transition {{ request()->routeIs('gudang.bahan_masuk.material.*') ? 'bg-indigo-50 text-indigo-600 font-bold' : '' }}">
                    <i class="fas fa-file-invoice w-5"></i> Order Customer
                </a>
                <a href="{{ route('gudang.bahan_masuk.produksi') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-indigo-50 transition {{ request()->is('gudang/bahan-masuk/produksi') ? 'bg-indigo-50 text-indigo-600 font-bold' : '' }}">
                    <i class="fas fa-download w-5"></i> Produk Masuk
                </a>
                <a href="{{ route('gudang.stok.bahan') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-indigo-50 transition {{ request()->routeIs('gudang.stok.bahan') ? 'bg-indigo-50 text-indigo-600 font-bold' : '' }}">
                    <i class="fas fa-flask w-5"></i> Stok Bahan
                </a>
                <a href="{{ route('gudang.stok.produk') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-indigo-50 transition {{ request()->routeIs('gudang.stok.produk') ? 'bg-indigo-50 text-indigo-600 font-bold' : '' }}">
                    <i class="fas fa-box-open w-5"></i> Stok Produk Jadi
                </a>

                {{-- Role: Produksi --}}
                @elseif(auth()->user()->level === 'produksi')
                <div class="text-[10px] font-bold text-gray-400 px-3 py-2 uppercase tracking-widest">Menu Produksi</div>
                <a href="{{ route('produksi.dashboard') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-indigo-50 transition {{ request()->routeIs('produksi.dashboard') ? 'bg-indigo-50 text-indigo-600 font-bold' : '' }}">
                    <i class="fas fa-industry w-5"></i> Dashboard
                </a>
                <a href="{{ route('produksi.order.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-indigo-50 transition {{ request()->routeIs('produksi.order.*') ? 'bg-indigo-50 text-indigo-600 font-bold' : '' }}">
                    <i class="fas fa-tools w-5"></i> Proses Produksi
                </a>
                <a href="{{ route('produksi.riwayat') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-indigo-50 transition {{ request()->routeIs('produksi.riwayat') ? 'bg-indigo-50 text-indigo-600 font-bold' : '' }}">
                    <i class="fas fa-history w-5"></i> Riwayat
                </a>
                @endif

                <div class="pt-4 border-t border-gray-50 mt-4">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center w-full px-3 py-2 rounded-lg bg-red-50 text-red-600 text-xs font-bold hover:bg-red-100 transition">
                            <i class="fas fa-sign-out-alt w-5"></i> Keluar Sistem
                        </button>
                    </form>
                </div>
                @endauth
            </nav>
        </aside>

        {{-- Content --}}
        <main class="flex-1 overflow-y-auto">
            <header class="bg-white border-b border-gray-100 sticky top-0 z-10">
                <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">
                            @yield('page_title', 'Dashboard')
                        </h2>
                        <p class="text-[10px] text-gray-400 font-medium uppercase tracking-wider">
                            @yield('page_subtitle', 'Sistem Informasi Manajemen Gudang')
                        </p>
                    </div>

                    @auth
                    <div class="flex items-center gap-3">
                        <div class="text-right">
                            <p class="text-xs font-bold text-gray-700">{{ auth()->user()->nama }}</p>
                            <p class="text-[10px] text-indigo-500 font-bold uppercase">{{ auth()->user()->level }}</p>
                        </div>
                        <div class="h-8 w-8 rounded-full bg-indigo-600 flex items-center justify-center text-white text-xs font-bold">
                            {{ substr(auth()->user()->nama, 0, 1) }}
                        </div>
                    </div>
                    @endauth
                </div>
            </header>

            {{-- Perbaikan: py-8 diubah menjadi py-4 untuk merapatkan margin atas --}}
            <section class="max-w-7xl mx-auto px-6 py-4">
                @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-100 text-green-700 text-sm flex items-center shadow-sm">
                    <i class="fas fa-check-circle mr-3 text-lg"></i>
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-700 text-sm flex items-center shadow-sm">
                    <i class="fas fa-exclamation-circle mr-3 text-lg"></i>
                    {{ session('error') }}
                </div>
                @endif

                @yield('content')
            </section>
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('scripts')
</body>

</html>