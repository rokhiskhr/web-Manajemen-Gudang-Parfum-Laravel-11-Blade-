<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Supplier;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index()
    {

        $queryMaterials = Material::where('kategori', '!=', 'produk jadi')->orderBy('nama_barang');
        $materials = $queryMaterials->paginate(10, ['*'], 'material_page')->withQueryString();


        $produkJadi = Material::where('kategori', 'produk jadi')
            ->orderBy('nama_barang', 'asc')
            ->paginate(10, ['*'], 'produk_page')
            ->withQueryString();

        $suppliers = Supplier::all();

        return view('master.material.index', compact('materials', 'produkJadi', 'suppliers'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('nama_sup', 'asc')->get();
        return view('master.material.create', compact('suppliers'));
    }

    /**
     * Fungsi Store: Menyimpan data baru & Otomatis keluar halaman
     */
    public function store(Request $request,)
    {

        $maxStok = 999999; // Default sangat besar
        if (strtoupper($request->nama_barang) == 'BIBIT') {
            $maxStok = 25;
        } elseif (strtoupper($request->nama_barang) == 'BOTOL' || $request->satuan == 'Dus') {
            $maxStok = 1000;
        }
        $request->validate([
            'nama_barang' => 'required|string|max:50',
            // Perbaikan: Ubah 'suppliers' menjadi 'master_supplier' sesuai database Anda
            'id_supplier' => 'required|exists:master_supplier,id',
            'jenis_bahan' => 'required|in:cair,padat',
            'satuan'      => 'required|max:50',
            'stok'        => 'required|numeric|min:0|max:' . $maxStok,
            'varian'      => 'nullable|string|max:50',
        ]);

        // 2. Logika Generate ID Otomatis (Varchar 20)
        $prefix = ($request->jenis_bahan == 'cair') ? 'PMC' : 'PMD';
        $autoID = $prefix . '-' . date('YmdHis');

        // 3. Simpan ke Database (Kolom 'id' sesuai master_material)
        \App\Models\Material::create([
            'id'          => substr($autoID, 0, 20), // Primary Key di SQL adalah 'id'
            'id_supplier' => $request->id_supplier,
            'nama_barang' => $request->nama_barang,
            'satuan'      => $request->satuan,
            'stok'        => $request->stok,
            'jenis_bahan' => $request->jenis_bahan,
            'kategori'    => 'material', // Sesuai kolom kategori
            'varian'      => $request->varian ?? '-',
        ]);

        // 4. Redirect Otomatis Keluar
        return redirect()->route('master.material.index')
            ->with('success', 'Material berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $material = Material::findOrFail($id);
        $suppliers = Supplier::orderBy('nama_sup', 'asc')->get();
        return view('master.material.edit', compact('material', 'suppliers'));
    }

    public function update(Request $request, string $id)
    {
        $material = Material::findOrFail($id);

        $request->validate([
            'nama_barang' => 'required|string',
            'satuan'      => 'required',
            'jenis_bahan' => 'required|in:cair,padat',
            'varian'      => 'nullable|string',
        ]);

        $material->update($request->all());

        return redirect()->route('master.material.index')
            ->with('success', 'Material berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $material = Material::findOrFail($id);
        $material->delete();

        return redirect()->route('master.material.index')->with('success', 'Data berhasil dihapus.');
    }

    public function show(string $id)
    {
        abort(404);
    }
}
