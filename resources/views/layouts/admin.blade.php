<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Gudang Parfum')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">
<div class="min-h-screen flex">

    {{-- Sidebar --}}
    <aside class="w-64 bg-white shadow-md hidden md:block">
        <div class="p-4 border-b">
            <h1 class="text-xl font-bold text-indigo-600">Gudang Parfum</h1>
        </div>
        <nav class="p-4 space-y-2 text-sm">
            @auth
                @if(auth()->user()->level === 'administrator')
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-indigo-50">
                        Dashboard Admin
                    </a>
                    <a href="{{ route('admin.order.index') }}" class="block px-3 py-2 rounded hover:bg-indigo-50">
                        Kelola Order
                    </a>
                    <a href="{{ route('master.material.index') }}" class="block px-3 py-2 rounded hover:bg-indigo-50">
                        Master Material
                    </a>
                    <a href="{{ route('master.supplier.index') }}" class="block px-3 py-2 rounded hover:bg-indigo-50">
                        Master Supplier
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded bg-red-500 text-white text-sm">
                        Logout
                    </button>
                </form>
            @endauth
        </nav>
    </aside>

    {{-- Content --}}
    <main class="flex-1">
        <header class="bg-white shadow">
            <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
                <div>
                    <h2 class="text-lg font-semibold">@yield('page_title', 'Dashboard')</h2>
                    <p class="text-xs text-gray-500">@yield('page_subtitle')</p>
                </div>
                @auth
                    <div class="text-xs text-gray-600">
                        Login sebagai: <span class="font-semibold">{{ auth()->user()->nama }}</span>
                        ({{ auth()->user()->level }})
                    </div>
                @endauth
            </div>
        </header>

        <section class="max-w-6xl mx-auto px-4 py-6">
            @if(session('success'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-700 text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-3 rounded bg-red-100 text-red-700 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </section>
    </main>
</div>
</body>
</html>
