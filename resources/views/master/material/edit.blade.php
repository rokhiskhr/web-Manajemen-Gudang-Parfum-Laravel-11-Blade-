@extends('layouts.app')

@section('title', 'Edit Material')
@section('page_title', 'Edit Material')
@section('page_subtitle', 'Perbarui data material')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 text-sm max-w-2xl border-t-4 border-indigo-500">
    <form method="POST" action="{{ route('master.material.update', $material->id) }}">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1 uppercase">ID Material</label>
                <input type="text" value="{{ $material->id }}"
                    class="w-full border rounded px-3 py-2 bg-gray-100 text-gray-500 cursor-not-allowed font-mono" readonly>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1 uppercase">Nama Material / Produk</label>
                <input type="text" name="nama_barang" value="{{ old('nama_barang', $material->nama_barang) }}"
                    class="w-full border rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1 uppercase">Supplier</label>
                <select name="id_supplier" class="w-full border rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    <option value="" disabled>- Pilih Supplier -</option>
                    @foreach($suppliers as $sup)
                    <option value="{{ $sup->id }}" {{ $material->id_supplier == $sup->id ? 'selected' : '' }}>
                        {{ $sup->nama_sup }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1 uppercase">Kategori</label>
                <select name="kategori" class="w-full border rounded px-3 py-2" required>
                    <option value="material" {{ $material->kategori=='material'?'selected':'' }}>Material</option>
                    <option value="produk jadi" {{ $material->kategori=='produk jadi'?'selected':'' }}>Produk Jadi</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1 uppercase">Jenis Bahan</label>
                <select name="jenis_bahan" class="w-full border rounded px-3 py-2" required>
                    <option value="cair" {{ $material->jenis_bahan=='cair'?'selected':'' }}>Cair (PMC)</option>
                    <option value="padat" {{ $material->jenis_bahan=='padat'?'selected':'' }}>Padat (PMD)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1 uppercase">Varian</label>
                <input type="text" name="varian" value="{{ old('varian', $material->varian) }}"
                    class="w-full border rounded px-3 py-2" placeholder="Contoh: Wangi Jeruk">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1 uppercase">Satuan</label>
                <select name="satuan" class="w-full border rounded px-3 py-2" required>
                    <option value="ml" {{ $material->satuan=='ml'?'selected':'' }}>ML</option>
                    <option value="gram" {{ $material->satuan=='gram'?'selected':'' }}>Gram</option>
                    <option value="pcs" {{ $material->satuan=='pcs'?'selected':'' }}>PCS</option>
                    <option value="dus" {{ $material->satuan=='dus'?'selected':'' }}>Dus</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1 uppercase">Stok Saat Ini</label>
                <input type="number" name="stok" value="{{ $material->stok }}"
                    class="w-full border rounded px-3 py-2 bg-gray-300" readonly>
                <small class="text-red-500">*Stok hanya bisa bertambah melalui menu Bahan Masuk/Produksi</small>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3 border-t pt-4">
            <a href="{{ route('master.material.index') }}"
                class="px-4 py-2 text-sm rounded border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
                Batal
            </a>
            <button type="submit"
                class="px-6 py-2 bg-indigo-600 text-white text-sm font-bold rounded shadow-sm hover:bg-indigo-700 transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection