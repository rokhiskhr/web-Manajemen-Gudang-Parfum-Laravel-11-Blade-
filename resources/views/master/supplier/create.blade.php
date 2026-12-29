@extends('layouts.app')

@section('title', 'Tambah Supplier')
@section('page_title', 'Tambah Supplier')
@section('page_subtitle', 'Input master supplier baru')

@section('content')
<div class="bg-white rounded-lg shadow p-2 text-sm max-w-md">
    <form method="POST" action="{{ route('admin.supplier.store') }}">
        @csrf

        <div class="mb-3">
            <label class="block text-xs text-gray-600 mb-1">ID Supplier</label>
            <input type="text" name="id" value="{{ old('id') }}"
                   class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mb-3">
            <label class="block text-xs text-gray-600 mb-1">Nama Supplier</label>
            <input type="text" name="nama_sup" value="{{ old('nama_sup') }}"
                   class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mt-4 flex justify-end space-x-2">
            <a href="{{ route('admin.supplier.index') }}"
               class="px-3 py-2 text-xs rounded border border-gray-300">
                Batal
            </a>
            <button type="submit"
                    class="px-4 py-2 bg-indigo-600 text-white text-xs rounded">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
