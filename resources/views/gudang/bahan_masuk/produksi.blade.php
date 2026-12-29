@extends('layouts.app')

@section('title', 'Produk masuk Gudang')
@section('page_title', 'Produk Masuk Gudang')
@section('page_subtitle', 'Input produk jadi masuk ke gudang')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow p-4 border-l-4 border-blue-500">
        <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Jenis Material</p>
        <p class="text-2xl font-black text-gray-800 mt-2">{{ $totalMaterial }} <span class="text-xs text-gray-400 font-normal">Item</span></p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 border-l-4 border-indigo-500">
        <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Stok Bahan Mentah</p>
        <p class="text-2xl font-black text-gray-800 mt-2">{{ number_format($stokMaterial, 0, ',', '.') }} <span class="text-xs text-gray-400 font-normal">Kg</span></p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 border-l-4 border-emerald-500">
        <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Stok Produk Jadi</p>
        <p class="text-2xl font-black text-gray-800 mt-2">{{ number_format($stokProduk, 0, ',', '.') }} <span class="text-xs text-gray-400 font-normal">Dus</span></p>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden mt-2">
    <div class="p-4 border-b border-gray-100 flex justify-between items-center">
        <h3 class="text-sm font-bold text-gray-700 uppercase tracking-widest">Antrean Verifikasi Produksi</h3>
        <span class="bg-orange-100 text-orange-600 text-[10px] px-2 py-0.5 rounded-full font-bold">Perlu Konfirmasi</span>
    </div>
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-50 text-[10px] uppercase text-gray-500 tracking-wider">
                <th class="p-4 border-b">ID Order</th>
                <th class="p-4 border-b">Customer</th>
                <th class="p-4 border-b">Detail Produk</th>
                <th class="p-4 border-b text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr class="border-b text-xs hover:bg-gray-50 transition">
                <td class="p-4 text-indigo-600 font-mono font-bold">#{{ $order->id }}</td>
                <td class="p-4">
                    <span class="font-bold text-gray-800 block">{{ $order->customer->nama ?? 'Umum' }}</span>
                    <span class="text-[10px] text-gray-400">{{ \Carbon\Carbon::parse($order->tanggal)->format('d M Y') }}</span>
                </td>
                <td class="p-4">
                    @foreach($order->details as $detail)
                    <div class="mb-2 last:mb-0">
                        {{-- Menampilkan Nama Produk --}}
                        <span class="font-bold text-gray-700 block">
                            {{ $detail->produkMaster->nama ?? 'Produk Tidak Dikenal' }}
                        </span>
                        {{-- MENAMPILKAN VARIAN PRODUK --}}
                        @if($detail->produkMaster && $detail->produkMaster->varian_produk)
                        <span class="text-[9px] bg-blue-50 text-blue-600 px-1.5 py-0.5 rounded border border-blue-100 font-bold uppercase">
                            {{ $detail->produkMaster->varian_produk }}
                        </span>
                        @endif
                        <span class="text-gray-500 text-[10px]">({{ $detail->jumlah }} Dus)</span>
                    </div>
                    @endforeach
                </td>
                <td class="p-4 text-center">
                    @if($order->status == 'produksi')
                    <form action="{{ route('gudang.konfirmasi_produksi', $order->id) }}" method="POST" onsubmit="return confirm('Konfirmasi bahwa barang hasil produksi sudah masuk gudang?')">
                        @csrf
                        <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded shadow-sm text-[10px] font-black uppercase tracking-widest transition">
                            Verifikasi
                        </button>
                    </form>
                    @elseif($order->status == 'siap_kirim')
                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full font-black uppercase text-[9px] tracking-tighter">
                        Siap Kirim
                    </span>
                    @else
                    <span class="bg-gray-100 text-gray-500 px-3 py-1 rounded-full font-bold uppercase text-[9px]">
                        {{ str_replace('_', ' ', $order->status) }}
                    </span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="p-10 text-center text-gray-400 italic">Tidak ada antrean order saat ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection