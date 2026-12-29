@extends('layouts.app')

@section('title', 'Master Supplier')
@section('page_title', 'Master Supplier')
@section('page_subtitle', 'Data pemasok bahan dan produk')

@section('content')
<div class="p-1">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4">
            <div class="bg-white rounded-lg shadow p-5 border-t-4 border-indigo-600">
                <h3 class="font-bold text-gray-700 text-sm mb-4 uppercase">Tambah Supplier</h3>
                <form method="POST" action="{{ route('admin.supplier.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">ID Supplier</label>
                        <input type="text" class="w-full border rounded-md px-3 py-2 text-sm bg-gray-50 text-gray-400 cursor-not-allowed"
                            placeholder="Otomatis oleh sistem..." disabled>
                    </div>

                    <div class="mb-6">
                        <label class="block text-xs font-bold text-gray-600 mb-1 uppercase">Nama Supplier</label>
                        <input type="text" name="nama_sup"
                            class="w-full border rounded-md px-3 py-2 text-sm focus:ring-1 focus:ring-indigo-500 outline-none"
                            placeholder="Nama Perusahaan" required>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-2.5 rounded text-[10px] uppercase tracking-widest hover:bg-indigo-700 transition">
                        Simpan Supplier
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-8">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="bg-gray-50 px-4 py-3 border-b">
                    <h3 class="font-bold text-gray-700 text-xs uppercase">Daftar Pemasok Aktif</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-xs">
                        <thead class="bg-white">
                            <tr class="text-gray-400 border-b">
                                <th class="px-4 py-3 text-left font-bold uppercase tracking-tighter">ID</th>
                                <th class="px-4 py-3 text-left font-bold uppercase tracking-tighter">Nama Supplier</th>
                                <th class="px-4 py-3 text-center font-bold uppercase tracking-tighter">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($suppliers as $s)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 font-mono text-indigo-600 font-bold">{{ $s->id }}</td>
                                <td class="px-4 py-3 font-medium text-gray-700">{{ $s->nama_sup }}</td>
                                <td class="px-4 py-3 text-center">
                                    <div class="flex justify-center gap-3">
                                        <form method="POST" action="{{ route('admin.supplier.destroy', $s->id) }}"
                                            onsubmit="return confirm('Hapus supplier ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-[10px] font-bold text-red-500 hover:underline uppercase">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-4 py-10 text-center text-gray-400 italic">
                                    Belum ada data supplier.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection