@extends('layouts.app')

@section('title', 'Bahan Masuk Material')
@section('page_title', 'order customer')
@section('page_subtitle', 'Input bahan mentah cair/padat ke gudang')

@section('content')
<div class="bg-white rounded-lg shadow p-4 mt-0">
    <h3 class="text-sm font-semibold mb-3">Antrean Order Customer</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-xs border-collapse">
            <thead>
                <tr class="text-left border-b bg-gray-50">
                    <th class="py-2 px-2">ID Order</th>
                    <th class="py-2 px-2">Customer</th>
                    <th class="py-2 px-2">Item Pesanan</th>
                    <th class="py-2 px-2">Qty</th>
                    <th class="py-2 px-2 text-center">Aksi Gudang</th>
                </tr>
            </thead>
            <tbody>
                {{-- Tambahkan filter status agar yang sudah diproses (produksi) langsung hilang --}}
                @foreach($orders->where('status', 'pending') as $order)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="p-3 font-mono text-indigo-600 font-bold">{{ $order->id }}</td>
                    <td class="p-3 font-bold uppercase">{{ $order->customer->nama ?? 'N/A' }}</td>
                    <td class="p-3">
                        @foreach($order->details as $detail)
                        <span class="block text-[10px] bg-gray-100 mb-1 px-1 rounded">
                            {{ $detail->produkMaster->nama ?? 'N/A' }} ({{ $detail->jumlah }} Dus)
                        </span>
                        @endforeach
                    </td>
                    <td class="p-3 font-bold">{{ $order->details->sum('jumlah') }} DUS</td>
                    <td class="p-3 text-center">
                        <button type="button"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1 rounded-md font-bold btn-kerjakan"
                            data-id="{{ $order->id }}"
                            data-customer="{{ $order->customer->nama ?? 'N/A' }}"
                            data-details='@json($order->details->load("produkMaster"))'>
                            KERJAKAN
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="panel-produksi" class="hidden mt-4 bg-white p-6 rounded-lg shadow-md border-t-4 border-blue-600">
    <div class="mb-4">
        <h3 class="font-bold text-gray-700">Detail Kebutuhan Bahan: <span id="display-customer" class="text-blue-600"></span></h3>
    </div>

    <form action="" id="form-ambil-stok" method="POST">
        @csrf
        <table class="w-full text-left text-xs border-collapse border">
            <thead>
                <tr class="bg-gray-50 border-b">
                    <th class="p-2 border">Nama Produk</th>
                    <th class="p-2 border text-center">Jumlah</th>
                    <th class="p-2 border text-blue-700">Botol (Dus)</th>
                    <th class="p-2 border text-red-700">Bibit (1000 ML)</th>
                </tr>
            </thead>
            <tbody id="body-perhitungan"></tbody>
        </table>

        <div class="mt-4 text-center">
            <button type="submit" onclick="return confirm('Proses ambil stok?')"
                class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-lg font-bold shadow-lg">
                AMBIL STOK & KERJAKAN
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const buttons = document.querySelectorAll('.btn-kerjakan');

        buttons.forEach(btn => {
            btn.addEventListener('click', function() {
                try {
                    const orderId = btn.getAttribute('data-id');
                    const customerName = btn.getAttribute('data-customer');
                    const details = JSON.parse(btn.getAttribute('data-details'));

                    const panel = document.getElementById('panel-produksi');
                    const body = document.getElementById('body-perhitungan');
                    const form = document.getElementById('form-ambil-stok');

                    document.getElementById('display-customer').innerText = customerName;
                    document.getElementById('display-id-order').innerText = orderId;

                    // Set URL Form
                    form.action = "/gudang/order/ambil-stok/" + orderId;

                    body.innerHTML = '';
                    details.forEach(item => {
                        const produk = item.produk_master || item.produkMaster;
                        const nama = produk ? `${produk.nama} - ${produk.varian_produk}` : 'Tidak Diketahui';
                        const qty = parseFloat(item.jumlah);

                        // FIX: Perhitungan 0.1 KG per DUS
                        const bibit = (qty * 0.1).toFixed(3);

                        body.innerHTML += `
                        <tr class="border-b">
                            <td class="p-2 border font-bold uppercase text-[10px]">${nama}</td>
                            <td class="p-2 border text-center font-bold">${qty} DUS</td>
                            <td class="p-2 border font-black text-blue-700 bg-blue-50 text-center">${qty} PCS</td>
                            <td class="p-2 border font-black text-red-700 bg-red-50 text-center">${bibit} KG</td>
                        </tr>`;
                    });

                    panel.classList.remove('hidden');
                    panel.scrollIntoView({
                        behavior: 'smooth'
                    });
                } catch (e) {
                    console.error("Gagal memproses data order:", e);
                    alert("Terjadi kesalahan saat memuat data order.");
                }
            });
        });
    });
</script>
@endpush