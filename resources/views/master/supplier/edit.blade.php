@extends('layouts.app')

@section('title', 'Edit Supplier')
@section('page_title', 'Edit Supplier')
@section('page_subtitle', 'Perbarui data supplier')

@section('content')
<div class="bg-white rounded-lg shadow p-4 text-sm max-w-md">
    <form method="POST" action="{{ route('admin.supplier.update', $supplier->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="block text-xs text-gray-600 mb-1">ID Supplier</label>
            <input type="text" value="{{ $supplier->id }}"
                   class="w-full border rounded px-2 py-1 bg-gray-100" disabled>
        </div>

        <div class="mb-3">
            <label class="block text-xs text-gray-600 mb-1">Nama Supplier</label>
            <input type="text" name="nama_sup" value="{{ old('nama_sup', $supplier->nama_sup) }}"
                   class="w-full border rounded px-2 py-1" required>
        </div>

        <div class="mt-4 flex justify-end space-x-2">
            <a href="{{ route('admin.supplier.index') }}"
               class="px-3 py-2 text-xs rounded border border-gray-300">
                Batal
            </a>
            <button type="submit"
                    class="px-4 py-2 bg-indigo-600 text-white text-xs rounded">
                Update
            </button>
        </div>
    </form>
</div>
@endsection
