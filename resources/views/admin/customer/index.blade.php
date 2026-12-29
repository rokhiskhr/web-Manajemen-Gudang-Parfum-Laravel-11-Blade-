@extends('layouts.app')

@section('title', 'Master Customer')
@section('page_title', 'Master Customer')
@section('page_subtitle', 'Kelola data customer')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    {{-- Form Tambah Customer --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 h-fit">
        <h3 class="text-indigo-600 font-bold mb-4 flex items-center">
            <i class="fas fa-user-plus mr-2"></i> Tambah Customer
        </h3>

        <form action="{{ route('admin.customer.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">ID Customer</label>
                <input type="text" name="id" value="CUST-{{ date('His') }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-gray-400 text-xs font-mono" readonly>
                <small class="text-gray-400 italic">*Generate otomatis</small>
            </div>

            <div class="mb-3">
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Nama Lengkap</label>
                <input type="text" name="nama" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none transition" placeholder="Masukkan nama..." value="{{ old('nama') }}" required>
                @error('nama') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-3">
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">No. Handphone</label>
                <input type="text" name="no_hp" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none transition" placeholder="0812..." value="{{ old('no_hp') }}" required>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Alamat Lengkap</label>
                <textarea name="alamat" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none transition resize-none" placeholder="Alamat...">{{ old('alamat') }}</textarea>
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-2 rounded-lg hover:bg-indigo-700 shadow-sm transition">
                Simpan Customer
            </button>
        </form>
    </div>

    {{-- Tabel Daftar Customer --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 lg:col-span-2 overflow-hidden">
        <h3 class="text-gray-800 font-bold mb-4 flex items-center">
            <i class="fas fa-users mr-2 text-indigo-500"></i> Daftar Customer
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b">
                        <th class="px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Info Customer</th>
                        <th class="px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Alamat</th>
                        <th class="px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($customers as $c)
                    <tr class="hover:bg-indigo-50/30 transition">
                        <td class="px-4 py-3 text-gray-400 font-mono text-xs">{{ $c->id }}</td>

                        {{-- Form Update per Baris --}}
                        <td class="px-4 py-3">
                            <form action="{{ route('admin.customer.update', $c->id) }}" method="POST">
                                @csrf
                                @method('PUT') {{-- Pastikan menggunakan PUT sesuai rute --}}
                                <input type="text" name="nama" value="{{ $c->nama }}" class="bg-transparent border-b border-transparent focus:border-indigo-500 outline-none font-bold text-gray-700 w-full mb-1">
                                <input type="text" name="no_hp" value="{{ $c->no_hp }}" class="bg-transparent border-b border-transparent focus:border-indigo-500 outline-none text-xs text-gray-500 w-full">
                        </td>

                        <td class="px-4 py-3">
                            <textarea name="alamat" rows="1" class="bg-transparent border-b border-transparent focus:border-indigo-500 outline-none text-xs text-gray-600 w-full resize-none">{{ $c->alamat }}</textarea>
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <button type="submit" class="text-green-600 hover:text-green-800 p-1" title="Update">
                                    <i class="fas fa-check-circle text-lg"></i>
                                </button>
                            </form> {{-- Form Update ditutup di sini --}}

                                {{-- Form Delete Terpisah --}}
                                <form action="{{ route('admin.customer.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Hapus customer ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 p-1" title="Hapus">
                                        <i class="fas fa-trash-alt text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center text-gray-400 italic">Belum ada customer terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if(session('success'))
<script>
    Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}", showConfirmButton: false, timer: 1500 });
</script>
@endif
@endsection