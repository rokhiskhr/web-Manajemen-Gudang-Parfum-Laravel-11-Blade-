@extends('layouts.app')

@section('title', 'Kelola Order')
@section('page_title', 'Daftar Order')
@section('page_subtitle', 'Data order parfum dari customer')

@section('content')
<div class="mb-6 -mt-4">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-bold text-gray-800">Order Customer</h2>
        <a href="{{ route('admin.order.create') }}"
            class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-bold hover:bg-indigo-700 transition shadow-md flex items-center gap-2">
            <i class="fas fa-plus-circle"></i> Tambah Order
        </a>
    </div>

    {{-- Tabs Status --}}
    <div class="flex border-b border-gray-200 overflow-x-auto bg-white rounded-t-xl shadow-sm">
        @php
        $currentStatus = request('status', 'semua');
        $tabs = [
        'semua' => 'Semua',
        'pending' => 'Pending',
        'produksi' => 'Produksi',
        'siap_kirim' => 'Siap Kirim',
        'selesai' => 'Selesai',
        'batal' => 'Batal'
        ];
        @endphp

        @foreach($tabs as $key => $label)
        <a href="{{ route('admin.order.index', ['status' => $key]) }}"
            class="px-6 py-3 text-xs font-bold uppercase tracking-wider transition-all whitespace-nowrap border-b-2 {{ $currentStatus == $key ? 'border-indigo-600 text-indigo-600 bg-indigo-50/50' : 'border-transparent text-gray-400 hover:text-gray-600 hover:border-gray-300' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>
</div>

<div class="bg-white shadow-sm rounded-b-xl border border-gray-100 overflow-hidden">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50/50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">ID Order</th>
                <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Customer</th>
                <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Item Pesanan</th>
                <th class="px-6 py-4 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest">Tanggal</th>
                <th class="px-6 py-4 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest">Status</th>
                <th class="px-6 py-4 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($orders as $order)
            <tr class="hover:bg-indigo-50/20 transition">
                <td class="px-6 py-4">
                    <span class="font-mono text-[11px] text-indigo-600 font-bold bg-indigo-50 px-2 py-1 rounded">{{ $order->id }}</span>
                </td>

                <td class="px-6 py-4">
                    <div class="font-bold text-gray-800 uppercase tracking-tight">
                        {{ $order->customer->nama ?? 'Customer Tidak Ditemukan' }}
                    </div>
                </td>

                <td class="px-6 py-4">
                    @foreach($order->details as $detail)
                    <div class="mb-2 last:mb-0 p-2 bg-gray-50 rounded-lg border border-gray-100">
                        <div class="flex justify-between items-start gap-4">
                            <span class="font-bold text-gray-700 text-[11px] leading-tight uppercase">
                                @if($detail->produkMaster)
                                {{ $detail->produkMaster->nama }} - {{ $detail->produkMaster->varian_produk }}
                                @else
                                <span class="text-red-500 italic">ID: {{ $detail->id_produk }} (Master Kosong)</span>
                                @endif
                            </span>
                            <span class="bg-white px-2 py-0.5 rounded border text-indigo-600 font-black text-[10px]">
                                {{ $detail->jumlah }} DUS
                            </span>
                        </div>
                    </div>
                    @endforeach
                </td>

                <td class="px-6 py-4 text-center">
                    <span class="text-gray-500 font-medium text-[11px]">
                        {{ \Carbon\Carbon::parse($order->tanggal)->format('d M Y H:i') }}
                    </span>
                </td>

                <td class="px-6 py-4 text-center">
                    @php
                    $badgeStyle = [
                    'pending' => 'bg-yellow-50 text-yellow-600 border-yellow-100',
                    'produksi' => 'bg-blue-50 text-blue-600 border-blue-100',
                    'siap_kirim' => 'bg-purple-50 text-purple-600 border-purple-100',
                    'selesai' => 'bg-green-50 text-green-600 border-green-100',
                    'batal' => 'bg-red-50 text-red-600 border-red-100',
                    ][$order->status] ?? 'bg-gray-50 text-gray-600 border-gray-100';
                    @endphp
                    <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase border {{ $badgeStyle }}">
                        {{ str_replace('_', ' ', $order->status ?? 'unknown') }}
                    </span>
                </td>

                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center items-center gap-2">
                        {{-- Tombol SELESAI: Hanya muncul jika status siap_kirim --}}
                        @if($order->status == 'siap_kirim')
                        <form action="{{ route('admin.order.updateStatus', $order->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="selesai">
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-[10px] font-bold py-1.5 px-3 rounded shadow-sm transition flex items-center gap-1">
                                <i class="fas fa-check-double"></i> SELESAI
                            </button>
                        </form>
                        @endif

                        {{-- Tombol HAPUS: Hanya muncul jika status pending --}}
                        @if($order->status == 'pending')
                        <form action="{{ route('admin.order.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Hapus order ini secara permanen?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus Order">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                        @endif

                        {{-- Tampilan Gembok jika status bukan pending dan bukan siap_kirim --}}
                        @if($order->status == 'batal')
                        {{-- Tombol Hapus Permanen khusus status Batal --}}
                        <form action="{{ route('admin.order.forceDelete', $order->id) }}" method="POST" onsubmit="return confirm('Hapus permanen data order ini dari database?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition" title="Hapus Permanen">
                                <i class="fas fa-eraser"></i>
                            </button>
                        </form>
                        @elseif($order->status != 'pending' && $order->status != 'siap_kirim')
                        {{-- Gembok untuk Produksi & Selesai --}}
                        <span class="p-2 text-gray-300 cursor-not-allowed" title="Order terkunci">
                            <i class="fas fa-lock text-xs"></i>
                        </span>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-16 text-center">
                    <div class="flex flex-col items-center">
                        <i class="fas fa-inbox text-4xl text-gray-200 mb-2"></i>
                        <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Data Tidak Ditemukan</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if(method_exists($orders, 'links'))
    {{ $orders->links('pagination::tailwind') }}
    @endif
</div>
@endsection