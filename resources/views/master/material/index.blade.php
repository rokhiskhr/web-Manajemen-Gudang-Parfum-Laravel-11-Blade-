@extends('layouts.app')

@section('title', 'Master Material')
@section('page_title', 'Master Material')
@section('page_subtitle', 'Kelola data bahan mentah dan produk jadi')

@section('content')
<div class="p-3 space-y-10 -mt-4">
    {{-- TABEL 1: BAHAN MENTAH --}}
    <div class="bg-white rounded-lg shadow-md p-4 border-t-4 border-indigo-500">

        {{-- TAB FILTER (NAVIGASI) --}}
        <div class="flex border-b border-gray-100 mb-6">
            <a href="{{ route('master.material.index', ['filter' => 'semua']) }}"
                class="px-6 py-3 text-xs font-black uppercase tracking-widest transition-all {{ request('filter', 'semua') == 'semua' ? 'border-b-2 border-indigo-500 text-indigo-600 bg-indigo-50/50' : 'text-gray-400 hover:text-indigo-500' }}">
                Semua Material
            </a>
            <a href="{{ route('master.material.index', ['filter' => 'bibit']) }}"
                class="px-6 py-3 text-xs font-black uppercase tracking-widest transition-all {{ request('filter') == 'bibit' ? 'border-b-2 border-indigo-500 text-indigo-600 bg-indigo-50/50' : 'text-gray-400 hover:text-indigo-500' }}">
                Bibit (Cair)
            </a>
            <a href="{{ route('master.material.index', ['filter' => 'botol']) }}"
                class="px-6 py-3 text-xs font-black uppercase tracking-widest transition-all {{ request('filter') == 'botol' ? 'border-b-2 border-indigo-500 text-indigo-600 bg-indigo-50/50' : 'text-gray-400 hover:text-indigo-500' }}">
                Botol (Padat)
            </a>
        </div>

        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Daftar Bahan Mentah</h2>
                <p class="text-xs text-gray-500 uppercase tracking-tighter">
                    Menampilkan: <span class="font-bold text-indigo-600">{{ strtoupper(request('filter', 'Semua')) }}</span>
                </p>
            </div>
            <a href="{{ route('master.material.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider hover:bg-indigo-700 transition shadow-sm">+ Tambah Material</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border border-gray-100">
                <thead class="bg-gray-50 uppercase text-[10px] font-black text-gray-500 tracking-widest">
                    <tr>
                        <th class="px-4 py-3 border-b">ID</th>
                        <th class="px-4 py-3 border-b">Nama Barang</th>
                        <th class="px-4 py-3 border-b">Supplier</th>
                        <th class="px-4 py-3 border-b">Kategori</th>
                        <th class="px-4 py-3 border-b text-center">Stok</th>
                        <th class="px-4 py-3 border-b text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($materials as $m)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 font-mono text-[11px] text-indigo-600 font-bold">{{ $m->id }}</td>
                        <td class="px-4 py-3">
                            <span class="font-bold text-gray-700 uppercase block">{{ $m->nama_barang }}</span>
                            <span class="text-[9px] text-gray-400 font-bold uppercase tracking-tighter">{{ $m->varian ?? '-' }}</span>
                        </td>
                        <td class="px-4 py-3 text-gray-600 text-xs">
                            {{ $m->supplier->nama_sup ?? 'N/A' }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $m->kategori == 'cair' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700' }}">
                                {{ $m->kategori }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="font-black text-gray-800">{{ number_format($m->stok, 1, ',', '.') }}</span>
                            <span class="text-gray-400 text-[10px] uppercase ml-1">{{ $m->satuan }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center gap-3">
                                <a href="{{ route('master.material.edit', $m->id) }}" class="text-indigo-600 hover:text-indigo-900 font-bold text-xs uppercase">Edit</a>
                                <form action="{{ route('master.material.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus material ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:text-red-700 font-bold text-xs uppercase">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-gray-400 italic font-medium">Data {{ request('filter') }} tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            @if(method_exists($materials, 'links'))
            <div class="mt-4">
                {{ $materials->links('pagination::tailwind') }}
            </div>
            @endif
        </div>
    </div>

    {{-- TABEL 2: PRODUK JADI --}}
    <div class="bg-white rounded-lg shadow-md p-4 border-t-4 border-emerald-500">
        <div class="mb-4">
            <h2 class="text-lg font-bold text-gray-800">Daftar Produk Jadi</h2>
            <p class="text-xs text-gray-500 uppercase tracking-tighter">Hasil produksi yang siap dikirim</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border border-gray-100">
                <thead class="bg-gray-50 uppercase text-[10px] font-black text-gray-500 tracking-widest">
                    <tr>
                        <th class="px-4 py-3 border-b">ID</th>
                        <th class="px-4 py-3 border-b">Nama Produk</th>
                        <th class="px-4 py-3 border-b">Varian</th>
                        <th class="px-4 py-3 border-b text-center">Stok Jadi</th>
                        <th class="px-4 py-3 border-b text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($produkJadi as $produk)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 font-mono text-[11px] text-gray-400">{{ $produk->id }}</td>
                        <td class="px-4 py-3 font-bold text-emerald-700 uppercase">{{ $produk->nama_barang }}</td>
                        <td class="px-4 py-3 text-gray-600 text-xs italic font-bold uppercase">{{ $produk->varian ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="font-black text-emerald-600">{{ number_format($produk->stok, 0, ',', '.') }}</span>
                            <span class="text-gray-400 text-[10px] uppercase ml-1">{{ $produk->satuan }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center gap-3">
                                <a href="{{ route('master.material.edit', $produk->id) }}" class="text-indigo-600 hover:text-indigo-900 font-bold text-xs uppercase">Edit</a>
                                <form action="{{ route('master.material.destroy', $produk->id) }}" method="POST" onsubmit="return confirm('Hapus produk jadi?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:text-red-700 font-bold text-xs uppercase">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-gray-400 italic font-medium">Belum ada stok produk jadi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            @if(method_exists($produkJadi, 'links'))
            <div class="mt-4">
                {{ $produkJadi->links('pagination::tailwind') }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection