@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Administrator')
@section('page_subtitle', 'Ringkasan order parfum')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-lg font-semibold">Dashboard Administrator</h1>

</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-xs text-gray-500">Order Pending</p>
        <p class="text-2xl font-bold text-yellow-500 mt-2">{{ $totalPending }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-xs text-gray-500">Sedang Produksi</p>
        <p class="text-2xl font-bold text-blue-500 mt-2">{{ $totalProduksi }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-xs text-gray-500">Siap Kirim</p>
        <p class="text-2xl font-bold text-green-500 mt-2">{{ $totalSiapKirim }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-xs text-gray-500">Selesai</p>
        <p class="text-2xl font-bold text-green-500 mt-2">{{ $totalSelesai }}</p>
    </div>
</div>
@endsection
