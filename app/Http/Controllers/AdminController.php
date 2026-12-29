<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Supplier;
use App\Models\DetailOrder;
use App\Models\Customer;
use App\Models\Material;
use App\Models\ProdukMaster;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $status = $request->query('status', 'semua');

        $totalPending   = Order::where('status', 'pending')->count();
        $totalProduksi  = Order::where('status', 'produksi')->count();
        $totalSiapKirim = Order::where('status', 'siap_kirim')->count();
        $totalSelesai   = Order::where('status', 'selesai')->count();

        return view('admin.dashboard', compact(
            'totalPending',
            'totalProduksi',
            'totalSiapKirim',
            'totalSelesai',
            'orders'
        ));
    }

    // ==========================================
    // MASTER PRODUK (Tabel: nama_produk)
    // ==========================================

    public function produkIndex()
    {
        $produks = ProdukMaster::orderBy('nama', 'asc')->get();
        return view('master.produk.index', compact('produks'));
    }

    public function produkStore(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'varian_produk' => 'required|string|max:255',
        ]);

        $autoID = 'PRD-' . date('His');

        ProdukMaster::create([
            'id' => $autoID,
            'nama' => $request->nama,
            'varian_produk' => $request->varian_produk,
        ]);

        return redirect()->back()->with('success', 'Master produk berhasil didaftarkan.');
    }

    // ==========================================
    // CUSTOMER MANAGEMENT
    // ==========================================

    public function customerIndex()
    {
        $customers = Customer::orderBy('nama')->get();
        return view('admin.customer.index', compact('customers'));
    }

    public function customerStore(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:20',
        ]);

        $autoID = 'CUST-' . date('His');

        Customer::create([
            'id'     => $autoID,
            'nama'   => $request->nama,
            'alamat' => $request->alamat,
            'no_hp'  => $request->no_hp,
        ]);

        return redirect()->route('admin.customer.index')->with('success', "Customer baru ($autoID) berhasil ditambahkan!");
    }

    public function customerUpdate(Request $request, $id)
    {
        $request->validate([
            'nama'   => 'required|string|max:100',
            'no_hp'  => 'required',
            'alamat' => 'required',
        ]);

        $customer = Customer::findOrFail($id);
        $customer->update($request->all());

        return redirect()->route('admin.customer.index')->with('success', 'Data customer berhasil diperbarui.');
    }

    public function customerDestroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();
        return redirect()->route('admin.customer.index')->with('success', 'Customer berhasil dihapus!');
    }

    // ==========================================
    // MASTER MATERIAL (Bahan Mentah & Produk Jadi)
    // ==========================================

    public function materialIndex(Request $request)
    {
        // PERBAIKAN: Menambahkan Logika Filter Bibit & Botol
        $filter = $request->query('filter', 'semua');
        $query = Material::with('supplier')->orderBy('nama_barang', 'asc');

        if ($filter == 'bibit') {
            $query->where('kategori', 'cair');
        } elseif ($filter == 'botol') {
            $query->where('kategori', 'padat');
        } else {
            $query->whereIn('kategori', ['cair', 'padat']);
        }

        $materials = $query->get();

        $produkJadi = Material::where('kategori', 'produk jadi')
            ->orderBy('nama_barang', 'asc')
            ->get();

        $suppliers = Supplier::orderBy('nama_sup', 'asc')->get();

        return view('master.material.index', compact('materials', 'produkJadi', 'suppliers'));
    }

    public function materialStore(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori'    => 'required',
            'satuan'      => 'required|in:Kg,Dus',
            'stok'        => 'required|numeric|min:0',
            'id_supplier' => 'required',
        ]);

        $existingMaterial = Material::where('nama_barang', $request->nama_barang)
            ->where('varian', $request->varian)
            ->where('id_supplier', $request->id_supplier)
            ->first();

        if ($existingMaterial) {
            $existingMaterial->increment('stok', $request->stok);
            return redirect()->route('master.material.index')->with('success', "Stok {$request->nama_barang} berhasil ditambahkan!");
        } else {
            $autoID = 'MAT-' . date('YmdHis');

            Material::create([
                'id'          => $autoID,
                'nama_barang' => $request->nama_barang,
                'kategori'    => $request->kategori,
                'varian'      => $request->varian,
                'stok'        => $request->stok,
                'satuan'      => $request->satuan,
                'id_supplier' => $request->id_supplier,
                'jenis_bahan' => ($request->kategori == 'cair') ? 'Cair' : (($request->kategori == 'padat') ? 'Padat' : 'Produk Jadi'),
            ]);

            return redirect()->route('master.material.index')->with('success', "Material berhasil didaftarkan!");
        }
    }

    public function materialEdit($id)
    {
        $material = Material::findOrFail($id);
        $suppliers = Supplier::orderBy('nama_sup', 'asc')->get();
        return view('master.material.edit', compact('material', 'suppliers'));
    }

    public function materialUpdate(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori'    => 'required',
            'satuan'      => 'required',
            'stok'        => 'required|numeric',
        ]);

        $material = Material::findOrFail($id);
        $material->update([
            'nama_barang' => $request->nama_barang,
            'id_supplier' => $request->id_supplier,
            'kategori'    => $request->kategori,
            'varian'      => $request->varian,
            'satuan'      => $request->satuan,
            'stok'        => $request->stok,
            'jenis_bahan' => ($request->kategori == 'cair') ? 'Cair' : (($request->kategori == 'padat') ? 'Padat' : 'Produk Jadi'),
        ]);

        return redirect()->route('master.material.index')->with('success', 'Material berhasil diperbarui!');
    }

    public function materialDestroy($id)
    {
        $material = Material::findOrFail($id);
        $material->delete();
        return back()->with('success', 'Material berhasil dihapus!');
    }

    // ==========================================
    // ORDER FUNCTIONS (Dengan Pengurangan Stok Bahan Mentah)
    // ==========================================

    public function orderIndex(Request $request)
    {
        $status = $request->query('status', 'semua');
        $query = Order::with(['customer', 'details.produkMaster'])->orderBy('tanggal', 'desc');

        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        $orders = $query->paginate(5)->withQueryString();

        return view('admin.order.index', compact('orders'));
    }

    public function orderCreate()
    {
        $customers = Customer::orderBy('nama')->get();
        $productNames = ProdukMaster::orderBy('nama', 'asc')->get();

        return view('admin.order.create', compact('customers', 'productNames'));
    }

    public function orderStore(Request $request)
    {
        $request->validate([
            'id'                 => 'required|string',
            'id_customer'        => 'required',
            'tanggal'            => 'required|date',
            'produk'             => 'required|array|min:1',
            'produk.*.id_produk' => 'required|exists:nama_produk,id',
            'produk.*.jumlah'    => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $order = Order::create([
                'id'          => $request->id,
                'id_customer' => $request->id_customer,
                'status'      => 'pending',
                'tanggal'     => $request->tanggal . " " . date("H:i:s"),
            ]);

            foreach ($request->produk as $item) {
                DetailOrder::create([
                    'id'        => uniqid(),
                    'id_order'  => $order->id,
                    'id_produk' => $item['id_produk'],
                    'jumlah'    => $item['jumlah'],
                ]);

                // --- PERBAIKAN: LOGIKA PENGURANGAN STOK OTOMATIS ---
                $master = ProdukMaster::find($item['id_produk']);
                if ($master) {
                    $varian = trim($master->varian_produk);
                    $qtyOrder = $item['jumlah'];

                    // 1. Kurangi Bibit (Kategori Cair): -0.100kg per dus
                    Material::where('kategori', 'cair')
                        ->where('varian', $varian)
                        ->decrement('stok', ($qtyOrder * 0.100));

                    // 2. Kurangi Botol (Kategori Padat): -1 per dus
                    Material::where('kategori', 'padat')
                        ->where('varian', $varian)
                        ->decrement('stok', $qtyOrder);
                }
            }

            DB::commit();
            return redirect()->route('admin.order.index')->with('success', 'Order disimpan & stok otomatis berkurang.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function orderUpdateStatus(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|in:pending,produksi,siap_kirim,selesai,batal',
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return back()->with('success', 'Status order berhasil diperbarui.');
    }

    public function orderDestroy($id)
    {
        DB::beginTransaction();
        try {
            $order = Order::with('details.produkMaster')->findOrFail($id);

            // LOGIKA: Kembalikan stok bahan mentah jika order dibatalkan (tong sampah dipencet)
            foreach ($order->details as $detail) {
                $master = $detail->produkMaster;
                if ($master) {
                    $qtyOrder = $detail->jumlah;
                    $kebutuhanBibit = $qtyOrder * 0.100;
                    $varian = trim($master->varian_produk);

                    // Kembalikan Cair
                    $bibit = Material::where('kategori', 'cair')->where('varian', $varian)->first();
                    if ($bibit) $bibit->increment('stok', $kebutuhanBibit);

                    // Kembalikan Padat
                    $botol = Material::where('kategori', 'padat')->where('varian', $varian)->first();
                    if ($botol) $botol->increment('stok', $qtyOrder);
                }
            }

            // PERBAIKAN: Ubah status menjadi 'batal' agar masuk ke tab BATAL
            $order->update(['status' => 'batal']);

            DB::commit();
            return redirect()->back()->with('success', 'Order dipindahkan ke daftar Batal & stok dikembalikan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function orderForceDelete($id)
    {
        $order = Order::findOrFail($id);

        // Pastikan hanya menghapus jika statusnya sudah 'batal'
        if ($order->status == 'batal') {
            $order->delete();
            return redirect()->back()->with('success', 'Order berhasil dihapus permanen.');
        }

        return redirect()->back()->with('error', 'Hanya order batal yang bisa dihapus.');
    }

    // ==========================================
    // MASTER SUPPLIER
    // ==========================================

    public function supplierIndex()
    {
        $suppliers = Supplier::orderBy('nama_sup', 'asc')->get();
        return view('master.supplier.index', compact('suppliers'));
    }

    public function supplierStore(Request $request)
    {
        $request->validate([
            'nama_sup' => 'required|string|max:255',
        ]);

        $latest = Supplier::orderBy('id', 'desc')->first();
        $number = 1;

        if ($latest) {
            $number = (int) substr($latest->id, 4) + 1;
        }

        $autoID = 'SUP-' . str_pad($number, 3, '0', STR_PAD_LEFT);
        Supplier::create([
            'id'       => $autoID,
            'nama_sup' => $request->nama_sup,
        ]);

        return redirect()->route('admin.supplier.index')->with('success', "Supplier $autoID berhasil ditambahkan!");
    }

    public function supplierUpdate(Request $request, $id)
    {
        $request->validate([
            'nama_sup' => 'required|string|max:255',
        ]);

        $supplier = Supplier::findOrFail($id);
        $supplier->update([
            'nama_sup' => $request->nama_sup
        ]);

        return redirect()->route('admin.supplier.index')->with('success', 'Data supplier berhasil diperbarui!');
    }

    public function supplierDestroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();
        return back()->with('success', 'Supplier berhasil dihapus!');
    }
}
