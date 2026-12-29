@extends('layouts.app')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Riwayat Produksi</h2>
        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">Total: {{ $riwayat->count() }} Entry</span>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-200">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-4">ID Order</th>
                    <th class="px-6 py-4">Produk & Varian</th>
                    <th class="px-6 py-4 text-center">Jumlah</th>
                    <th class="px-6 py-4 text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $item)
                <tr class="bg-white border-b hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium text-gray-900">
                        <span class="text-indigo-600 font-mono">{{ $item->id_order }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-gray-800 uppercase">
                            {{-- PERBAIKAN: Memanggil nama dari relasi produkMaster --}}
                            {{ $item->produkMaster->nama ?? 'Produk Tidak Dikenal' }}
                        </div>
                        <div class="text-[10px] text-gray-500 font-medium italic">
                            {{-- PERBAIKAN: Memanggil varian_produk --}}
                            Varian: {{ $item->produkMaster->varian_produk ?? '-' }}
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full font-bold">
                            {{ $item->jumlah }} Dus
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center text-emerald-600 font-bold text-xs">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            Selesai Produksi
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-gray-400 italic">
                        Belum ada riwayat produksi saat ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">
            @if(method_exists($riwayat, 'links'))
            {{ $riwayat->links('pagination::tailwind') }}
            @endif
        </div>
    </div>
</div>
@endsection