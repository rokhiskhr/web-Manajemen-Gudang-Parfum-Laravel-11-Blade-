@extends('layouts.app')

@section('title', 'Stok Barang')
@section('page_title', 'Stok Bahan & Produk')
@section('page_subtitle', 'Daftar stok di gudang parfum')

@section('content')
<div class="bg-white rounded-lg shadow overflow-hidden text-sm">
    <table class="min-w-full">
        <thead class="bg-gray-50">
        <tr>
            <th class="px-4 py-2 text-left">ID</th>
            <th class="px-4 py-2 text-left">Nama Barang</th>
            <th class="px-4 py-2 text-left">Kategori</th>
            <th class="px-4 py-2 text-left">Jenis</th>
            <th class="px-4 py-2 text-left">Varian</th>
            <th class="px-4 py-2 text-right">Stok</th>
        </tr>
        </thead>
        <tbody>
        @forelse($materials as $m)
            <tr class="border-t">
                <td class="px-4 py-2">{{ $m->id }}</td>
                <td class="px-4 py-2">{{ $m->nama_barang }}</td>
                <td class="px-4 py-2">{{ $m->kategori }}</td>
                <td class="px-4 py-2">{{ $m->jenis_bahan }}</td>
                <td class="px-4 py-2">{{ $m->varian }}</td>
                <td class="px-4 py-2 text-right">{{ $m->stok }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-4 py-4 text-center text-gray-500">
                    Belum ada data material.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
