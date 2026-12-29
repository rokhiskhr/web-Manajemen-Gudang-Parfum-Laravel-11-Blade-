@extends('layouts.app')

@section('title', 'Order Siap Produksi')
@section('page_title', 'Proses Produksi')
@section('page_subtitle', 'Kelola antrean produksi parfum')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden -mt-4">
    {{-- Header Tabel yang Lebih Ramping --}}
    <div class="p-4 border-b border-gray-50 flex justify-between items-center bg-gray-50/30">
        <h3 class="text-xs font-bold text-gray-600 uppercase tracking-wider">
            <i class="fas fa-stream mr-2 text-indigo-500"></i> Antrean Produksi
        </h3>
        <span class="bg-indigo-100 text-indigo-700 text-[10px] font-bold px-2 py-0.5 rounded">
            {{ $orders->count() }} Order
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="bg-white border-b shadow-sm">
                    <th class="px-4 py-3 text-[10px] font-bold text-gray-400 uppercase">ID / Customer</th>
                    <th class="px-4 py-3 text-[10px] font-bold text-gray-400 uppercase">Produk Jadi</th>
                    <th class="px-4 py-3 text-[10px] font-bold text-gray-400 uppercase">Estimasi Bahan</th>
                    <th class="px-4 py-3 text-[10px] font-bold text-gray-400 uppercase text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($orders as $order)
                <tr class="hover:bg-indigo-50/10 transition-colors">
                    {{-- Kolom 1: ID & Customer --}}
                    <td class="px-4 py-4 align-top">
                        <div class="text-[11px] font-mono text-indigo-600 font-bold mb-1">{{ $order->id }}</div>
                        <div class="text-xs font-bold text-gray-800 uppercase">
                            {{ $order->customer->nama ?? 'Customer Tidak Ditemukan' }}
                        </div>
                    </td>

                    {{-- Kolom 2: Produk Jadi (Relasi produkMaster) --}}
                    <td class="px-4 py-4 align-top">
                        @foreach($order->details as $detail)
                        <div class="text-[11px] mb-2">
                            @if($detail->produkMaster)
                                <div class="text-gray-700 font-medium">
                                    {{ $detail->produkMaster->nama ?? 'Produk Tidak Ditemukan' }}
                                </div>
                                <div class="text-indigo-500 font-bold">
                                    {{ $detail->produkMaster->varian_produk ?? '' }} 
                                    <span class="text-gray-400">({{ $detail->jumlah }} Dus)</span>
                                </div>
                            @else
                                <span class="text-red-500 italic text-[10px]">Produk ({{ $detail->id_produk }}) Tidak Ada</span>
                            @endif
                        </div>
                        @endforeach
                    </td>

                    {{-- Kolom 3: Resep Bahan --}}
                    <td class="px-4 py-4 align-top">
                        <div class="flex flex-wrap gap-2">
                            @foreach($order->details as $detail)
                                @php
                                    $qtyOrder = $detail->jumlah;
                                    $bibitKilo = $qtyOrder * 0.100; // Contoh rumus resep
                                    $namaProduk = $detail->produkMaster->nama ?? 'N/A';
                                @endphp
                                <div class="bg-gray-50 border border-gray-100 p-2 rounded text-[10px] min-w-[120px]">
                                    <div class="font-bold text-gray-400 border-b border-gray-100 mb-1 pb-1"> {{ $namaProduk }} {{ $detail->produkMaster->varian_produk ?? '' }} </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500 italic">Estimasi Bibit:</span>
                                        <span class="font-bold text-indigo-600">{{ number_format($bibitKilo, 2) }} Kg</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500 italic">Kebutuhan Botol:</span>
                                        <span class="font-bold text-gray-700">{{ $qtyOrder }} Dus</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </td>

                    {{-- Kolom 4: Tombol Selesai --}}
                    <td class="px-4 py-4 text-center align-middle">
                        <form action="{{ route('produksi.proses', $order->id) }}" method="POST" onsubmit="return confirm('Konfirmasi bahwa produksi untuk order ini telah selesai?')">
                            @csrf
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-[10px] font-bold py-2 px-4 rounded shadow-sm transition inline-flex items-center gap-1 uppercase tracking-wider">
                                <i class="fas fa-check-circle"></i> Selesai Produksi
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-16 text-center text-gray-300">
                        <i class="fas fa-clipboard-list text-3xl mb-2"></i>
                        <p class="text-xs uppercase tracking-widest font-bold">Tidak ada antrean produksi</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection