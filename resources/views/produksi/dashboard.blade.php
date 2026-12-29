@extends('layouts.app')

@section('title', 'Dashboard Produksi')
@section('page_title', 'Dashboard Admin Produksi')
@section('page_subtitle', 'Monitoring order dan hasil produksi harian')

@section('content')
<div class="p-4 space-y-6">
    {{-- Header Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-indigo-600 p-6 rounded-2xl text-white shadow-lg">
            <h3 class="text-xs font-bold opacity-80 uppercase tracking-widest">Order Status Produksi</h3>
            <p class="text-4xl font-black mt-2">{{ $orderSiap }}</p>
            <p class="text-[10px] mt-1 opacity-70">Menunggu proses produksi</p>
        </div>
    </div>

    {{-- Diagram Hasil Produksi --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-700 mb-4 text-sm uppercase tracking-wider">Produksi Harian (7 Hari Terakhir)</h3>
            <div style="height: 300px;">
                <canvas id="chartHarian"></canvas>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-700 mb-4 text-sm uppercase tracking-wider">Produksi Bulanan (Tahun {{ date('Y') }})</h3>
            <div style="height: 300px;">
                <canvas id="chartBulanan"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Grafik Harian (X)
        const ctxHarian = document.getElementById('chartHarian').getContext('2d');
        new Chart(ctxHarian, {
            type: 'line',
            data: {
                labels: {
                    !!json_encode($labelsHarian) !!
                },
                datasets: [{
                    label: 'Total Pesanan Selesai',
                    data: {
                        !!json_encode($dataHarian) !!
                    },
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        // Grafik Bulanan (Y)
        const ctxBulanan = document.getElementById('chartBulanan').getContext('2d');
        new Chart(ctxBulanan, {
            type: 'bar',
            data: {
                labels: {
                    !!json_encode($labelsBulanan) !!
                },
                datasets: [{
                    label: 'Total Selesai Per Bulan',
                    data: {
                        !!json_encode($dataBulanan) !!
                    },
                    backgroundColor: '#10b981',
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    });
</script>
@endpush