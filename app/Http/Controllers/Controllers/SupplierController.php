<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // Tampilkan daftar supplier
    public function index()
    {
        $suppliers = Supplier::orderBy('nama_sup')->get();

        return view('master.supplier.index', compact('suppliers'));
    }

    // Form tambah supplier
    public function create()
    {
        return view('master.supplier.create');
    }

    // Simpan supplier baru
    public function store(Request $request)
    {
        $request->validate([
            'id'       => 'required|string|unique:master_supplier,id',
            'nama_sup' => 'required|string',
        ]);

        Supplier::create($request->only(['id', 'nama_sup']));

        return redirect()->route('master.supplier.index')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    // Form edit supplier
    public function edit(string $id)
    {
        $supplier = Supplier::findOrFail($id);

        return view('master.supplier.edit', compact('supplier'));
    }

    // Update supplier
    public function update(Request $request, string $id)
    {
        $supplier = Supplier::findOrFail($id);

        $request->validate([
            'nama_sup' => 'required|string',
        ]);

        $supplier->update($request->only(['nama_sup']));

        return redirect()->route('admin.supplier.index')
            ->with('success', 'Supplier berhasil diperbarui.');
    }

    // Hapus supplier
    public function destroy(string $id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();

        return redirect()->route('master.supplier.index')
            ->with('success', 'Supplier berhasil dihapus.');
    }

    // show() tidak dipakai
    public function show(string $id)
    {
        abort(404);
    }
}
