@extends('layouts.app')

@section('title', 'Stok Bahan Mentah')
@section('page_title', 'Stok Bahan Mentah')
@section('page_subtitle', 'Daftar persediaan bahan baku di gudang')

@section('content')
<div class="bg-white rounded-lg shadow-md border-t-4 border-indigo-500 overflow-hidden">
    
    {{-- TAB FILTER (NAVIGASI) - Disamakan dengan Master Material --}}
    <div class="flex border-b border-gray-100 bg-gray-50/50">
        <a href="{{ route('gudang.stok.bahan', ['filter' => 'semua']) }}" 
           class="px-6 py-3 text-xs font-black uppercase tracking-widest transition-all {{ request('filter', 'semua') == 'semua' ? 'border-b-2 border-indigo-500 text-indigo-600 bg-white' : 'text-gray-400 hover:text-indigo-500' }}">
            Semua Material
        </a>
        <a href="{{ route('gudang.stok_bahan', ['filter' => 'bibit']) }}" 
           class="px-6 py-3 text-xs font-black uppercase tracking-widest transition-all {{ request('filter') == 'bibit' ? 'border-b-2 border-indigo-500 text-indigo-600 bg-white' : 'text-gray-400 hover:text-indigo-500' }}">
            Bibit (Cair)
        </a>
        <a href="{{ route('gudang.stok_bahan', ['filter' => 'botol']) }}" 
           class="px-6 py-3 text-xs font-black uppercase tracking-widest transition-all {{ request('filter') == 'botol' ? 'border-b-2 border-indigo-500 text-indigo-600 bg-white' : 'text-gray-400 hover:text-indigo-500' }}">
            Botol (Padat)
        </a>
    </div>

    <div class="p-4 bg-white border-b border-gray-100">
        <h2 class="text-sm font-bold text-gray-700 uppercase tracking-widest">Daftar Persediaan Bahan</h2>
        <p class="text-[10px] text-gray-400 uppercase font-bold">
            Filter Aktif: <span class="text-indigo-500">{{ request('filter', 'Semua') }}</span>
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead class="bg-gray-50 uppercase text-[10px] font-black text-gray-500 tracking-widest border-b">
                <tr>
                    <th class="px-4 py-4">ID</th>
                    <th class="px-4 py-4">Nama Bahan</th>
                    <th class="px-4 py-4">Supplier</th>
                    <th class="px-4 py-4">Kategori</th>
                    <th class="px-4 py-4">Varian</th>
                    <th class="px-4 py-4 text-right">Stok Gudang</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($materials as $m)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-mono text-[11px] text-indigo-600 font-bold">#{{ $m->id }}</td>
                    <td class="px-4 py-3 font-bold text-gray-800 uppercase italic tracking-tighter">{{ $m->nama_barang }}</td>
                    <td class="px-4 py-3">
                        @if($m->supplier)
                            <span class="text-indigo-600 font-bold text-[11px] uppercase">{{ $m->supplier->nama_sup }}</span>
                        @else
                            <span class="text-gray-300 italic text-[10px]">Tanpa Supplier</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase {{ $m->kategori == 'cair' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700' }}">
                            {{ $m->kategori }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-[11px] font-bold uppercase">{{ $m->varian ?? '-' }}</td>
                    <td class="px-4 py-3 text-right">
                        <span class="font-black text-gray-900 {{ $m->stok <= 10 ? 'text-red-600 animate-pulse' : '' }}">
                            {{-- Gunakan 3 desimal untuk Kg (Bibit) agar akurat --}}
                            {{ number_format($m->stok, ($m->satuan == 'Kg' ? 3 : 0), ',', '.') }}
                        </span>
                        <span class="text-gray-400 text-[9px] font-bold uppercase ml-1">{{ $m->satuan }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-12 text-center text-gray-400 italic font-medium">
                        <div class="flex flex-col items-center">
                            <span class="text-4xl mb-2">📦</span>
                            <p>Data stok kategori <span class="text-indigo-500 font-bold uppercase">{{ request('filter') }}</span> tidak ditemukan.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection