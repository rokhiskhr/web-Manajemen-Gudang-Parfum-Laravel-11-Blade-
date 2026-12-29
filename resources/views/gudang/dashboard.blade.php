@extends('layouts.app')

@section('title', 'Dashboard Gudang')
@section('page_title', 'Dashboard Gudang')
@section('page_subtitle', 'Statistik stok dan pergerakan barang di gudang')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    {{-- Info Total Jenis Material --}}
    <div class="bg-white rounded-lg shadow p-4 border-l-4 border-blue-500">
        <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Total Volume Material</p>
        <p class="text-2xl font-black text-gray-800 mt-2">{{ number_format($stokMaterial ?? 0, 1) }} <span class="text-xs text-gray-400 font-normal">Unit</span></p>
    </div>

    {{-- Info Stok Bahan Mentah --}}
    <div class="bg-white rounded-lg shadow p-4 border-l-4 border-indigo-500">
        <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Stok Bahan Mentah</p>
        <p class="text-2xl font-black text-gray-800 mt-2">{{ number_format($stokMaterial ?? 0, 0, ',', '.') }} <span class="text-xs text-gray-400 font-normal">Kg/Unit</span></p>
    </div>

    {{-- Info Stok Produk Jadi --}}
    <div class="bg-white rounded-lg shadow p-4 border-l-4 border-emerald-500">
        <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Stok Produk Jadi</p>
        <p class="text-2xl font-black text-gray-800 mt-2">{{ number_format($stokProduk ?? 0, 0, ',', '.') }} <span class="text-xs text-gray-400 font-normal">Dus</span></p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
    {{-- Diagram stok --}}
    <div class="bg-white rounded-lg shadow p-4">
        <h3 class="text-xs font-bold text-gray-700 uppercase tracking-widest mb-4">Visualisasi Stok</h3>
        <canvas id="stokChart" height="150"></canvas>
    </div>

    {{-- Stok Hampir Habis --}}
    <div class="bg-white rounded-lg shadow p-4">
        <h3 class="text-xs font-bold text-gray-700 uppercase tracking-widest mb-4">Peringatan Stok Rendah</h3>
        <div class="space-y-2">
            @forelse($stokMenipis ?? [] as $item)
            <div class="flex justify-between items-center bg-red-50 p-3 rounded-lg border border-red-100">
                <div>
                    <span class="text-xs font-bold text-red-700 block uppercase">{{ $item->nama_barang }}</span>
                    <span class="text-[10px] text-red-500 uppercase">{{ $item->varian ?? '-' }}</span>
                </div>
                <span class="text-xs bg-red-600 text-white px-3 py-1 rounded-md font-black italic">
                    {{ $item->stok }} {{ $item->satuan }}
                </span>
            </div>
            @empty
            <div class="text-center py-6">
                <p class="text-xs text-emerald-600 font-bold italic">✓ Semua stok aman di atas 10 item.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const canvas = document.getElementById('stokChart');
        if (canvas) {
            const ctx = canvas.getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    // Tambahkan fallback array kosong atau default agar tidak error
                    labels: @json($chartLabels ?? ['Data 1', 'Data 2']),
                    datasets: [{
                        label: 'Volume Stok',
                        data: @json($chartData ?? [0, 0]),
                        backgroundColor: ['#6366f1', '#10b981'],
                        borderRadius: 5
                    }],
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                display: false
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush