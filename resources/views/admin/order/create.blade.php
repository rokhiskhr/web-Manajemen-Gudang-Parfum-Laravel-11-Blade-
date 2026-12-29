@extends('layouts.app')

@section('title', 'Buat Order Baru')
@section('page_title', 'Buat Order Baru')
@section('page_subtitle', 'Input order dari administrator')

@section('content')
<form action="{{ route('admin.order.store') }}" method="POST" class="bg-white rounded-lg shadow p-4 text-sm -mt-4">
    @csrf
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div>
            <label class="block text-xs font-bold text-gray-600 mb-1">ID Order</label>
            <input type="text" name="id" value="ORD-{{ date('YmdHis') }}" class="w-full border rounded px-3 py-2 bg-gray-100 font-mono" readonly>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-600 mb-1">Tanggal</label>
            <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="w-full border rounded px-3 py-2 bg-gray-100" readonly>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-600 mb-1">Customer</label>
            <select name="id_customer" class="w-full border rounded px-3 py-2" required>
                <option value="">- pilih customer -</option>
                @foreach($customers as $c)
                <option value="{{ $c->id }}">{{ $c->nama }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <hr class="mb-6">

    <div class="bg-gray-50 p-4 rounded-lg mb-6 border border-gray-200">
        <h4 class="text-xs font-bold mb-3 uppercase text-gray-500 flex justify-between">
            <span>Tambah ke Keranjang</span>
        </h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1 uppercase">Pilih Produk & Varian</label>
                <select id="filter-produk" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-indigo-500">
                    <option value="">- Pilih Brand/Produk -</option>
                    {{-- Mengambil data dari Master Produk (tabel: nama_produk) --}}
                    @foreach($productNames as $p)
                    <option value="{{ $p->id }}">
                        {{ $p->nama }} - {{ $p->varian_produk }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1 uppercase">Jumlah (Dus)<small class="text-red-400 ml-1">144 pcs</small></label>
                <div class="flex gap-2">
                    <input type="number" id="jumlah-produk" value="0" min="0" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-indigo-500">
                    <button type="button" id="tambah-keranjang" class="bg-indigo-600 text-white px-5 py-2 rounded font-bold hover:bg-indigo-700 transition shadow-sm">
                        +
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b bg-gray-100">
                    <th class="p-3 text-xs font-bold text-gray-600 uppercase">Produk & Varian</th>
                    <th class="p-3 text-xs font-bold text-gray-600 text-center uppercase">Jumlah</th>
                    <th class="p-3 text-xs font-bold text-gray-600 text-center uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody id="keranjang-body">
                <tr id="empty-row">
                    <td colspan="3" class="p-8 text-center text-gray-400 italic">Keranjang masih kosong</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="mt-8 flex justify-end">
        <button type="submit" class="bg-indigo-600 text-white px-10 py-3 rounded-lg shadow-lg hover:bg-indigo-700 transition font-bold uppercase tracking-wider">
            Simpan Order
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let cartIndex = 0;
        const btnTambah = document.getElementById('tambah-keranjang');
        const tbody = document.getElementById('keranjang-body');

        btnTambah.addEventListener('click', function() {
            const selectProduk = document.getElementById('filter-produk');
            const inputJumlah = document.getElementById('jumlah-produk');

            const productId = selectProduk.value;
            const productText = selectProduk.options[selectProduk.selectedIndex].text;
            const jumlah = parseInt(inputJumlah.value);

            if (!productId || jumlah <= 0) {
                alert("Silakan pilih produk dan jumlah minimal 1!");
                return;
            }

            const emptyRow = document.getElementById('empty-row');
            if (emptyRow) emptyRow.remove();

            const row = document.createElement('tr');
            row.className = 'border-b hover:bg-gray-50';
            row.innerHTML = `
            <td class="p-3">
                <span class="font-medium text-gray-800">${productText}</span>
                <input type="hidden" name="produk[${cartIndex}][id_produk]" value="${productId}">
            </td>
            <td class="p-3 text-center">
                <span class="font-bold">${jumlah}</span>
                <input type="hidden" name="produk[${cartIndex}][jumlah]" value="${jumlah}">
            </td>
            <td class="p-3 text-center">
                <button type="button" class="text-red-500 font-bold hover:underline btn-hapus">Hapus</button>
            </td>
        `;

            tbody.appendChild(row);

            row.querySelector('.btn-hapus').onclick = function() {
                row.remove();
                if (tbody.rows.length === 0) renderEmptyRow();
            };

            cartIndex++;

            inputJumlah.value = 1;
            selectProduk.selectedIndex = 0;
        });

        function renderEmptyRow() {
            tbody.innerHTML = `<tr id="empty-row"><td colspan="3" class="p-8 text-center text-gray-400 italic">Keranjang masih kosong</td></tr>`;
        }
    });
</script>
@endpush