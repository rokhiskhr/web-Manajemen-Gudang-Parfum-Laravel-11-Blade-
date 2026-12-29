@extends('layouts.app')

@section('title', 'Master Produk')
@section('page_title', 'Master Produk')
@section('page_subtitle', 'Database Brand dan Varian Produk Jadi')

@section('content')
{{-- Menghilangkan margin atas yang berlebihan pada container utama --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 -mt-4">
    
    <div class="lg:col-span-1">
       {{-- Mengubah sticky top agar tidak terlalu jauh dari header --}}
       <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-2">
            <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4 flex items-center">
            <i class="fas fa-plus-circle mr-2 text-indigo-500"></i> Tambah Produk Baru</h3>
            
            <form action="{{ route('admin.produk.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Nama Brand / Produk</label>
                        <input type="text" name="nama" class="w-full border-gray-200 rounded-lg p-2.5 text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Contoh: Joliblis" required>
                    </div>
                    
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Varian Produk</label>
                        <input type="text" name="varian_produk" class="w-full border-gray-200 rounded-lg p-2.5 text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Contoh: Magic Shine" required>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl shadow-md transition-all flex items-center justify-center gap-2 mt-2">
                        <i class="fas fa-save"></i>
                        <span class="text-xs uppercase tracking-wider">Simpan Master</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-4 border-b border-gray-50 bg-gray-50/30">
                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
                    <i class="fas fa-list-ul mr-1"></i> Database Produk Master
                </h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="bg-white border-b border-gray-50">
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">ID</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Nama Produk</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Varian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-xs">
                        @forelse($produks as $p)
                        <tr class="hover:bg-indigo-50/30 transition">
                            <td class="px-6 py-4 font-mono text-indigo-600 font-bold uppercase">{{ $p->id }}</td>
                            <td class="px-6 py-4 font-bold text-gray-700 uppercase tracking-tight">{{ $p->nama }}</td>
                            <td class="px-6 py-4 text-gray-500 font-medium">{{ $p->varian_produk }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center text-gray-400 italic">
                                Belum ada data produk master yang didaftarkan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection