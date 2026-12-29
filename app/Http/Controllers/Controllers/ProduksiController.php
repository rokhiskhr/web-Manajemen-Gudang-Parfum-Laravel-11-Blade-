<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Produksi;
use App\Models\Material;
use App\Models\ProdukMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProduksiController extends Controller
{
    public function dashboard()
    {
        $orderSiap = Order::where('status', 'produksi')->count();

        $labels = [];
        $hasilFilling = $hasilPres = $distribusi = $barangRusak = [];
        $barangReject = $barangJadi = $barangDikirim = [];

        return view('produksi.dashboard', compact(
            'orderSiap',
            'labels',
            'hasilFilling',
            'hasilPres',
            'distribusi',
            'barangRusak',
            'barangReject',
            'barangJadi',
            'barangDikirim'
        ));
    }

    public function orderSiapProduksi()
    {
        // Mengambil order status 'produksi' dengan relasi produkMaster (tabel nama_produk)
        $orders = Order::where('status', 'produksi')
            ->with(['details.produkMaster', 'customer']) 
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('produksi.order.index', compact('orders'));
    }

    public function proses(Request $request, string $id_order)
    {
        $order = Order::with('details.produkMaster')->findOrFail($id_order);

        try {
            DB::beginTransaction();

            foreach ($order->details as $detail) {
                // 1. Simpan ke tabel Produksi (Riwayat)
                Produksi::create([
                    'id'         => uniqid(),
                    'id_produk'  => $detail->id_produk,
                    'id_order'   => $order->id,
                    'jumlah'     => $detail->jumlah,
                ]);

                // 2. LOGIKA OTOMATISASI STOK GUDANG (master_material)
                $master = $detail->produkMaster;

                if ($master) {
                    // Cari apakah produk ini sudah terdaftar di master_material sebagai 'produk jadi'
                    // Berdasarkan Nama dan Varian yang sama persis
                    $gudangJadi = Material::where('nama_barang', $master->nama)
                                ->where('varian', $master->varian_produk)
                                ->where('kategori', 'produk jadi')
                                ->first();

                    if ($gudangJadi) {
                        // JIKA ADA: Tambah stok yang tersedia
                        $gudangJadi->increment('stok', $detail->jumlah);
                    } else {
                        // JIKA TIDAK ADA: Buat baris baru di master_material
                        Material::create([
                            'id'          => 'PRD-' . date('YmdHis') . rand(10,99),
                            'nama_barang' => $master->nama,
                            'varian'      => $master->varian_produk,
                            'kategori'    => 'produk jadi',
                            'jenis_bahan' => 'Produk Jadi', 
                            'stok'        => $detail->jumlah,
                            'satuan'      => 'Dus',
                            'id_supplier' => null, 
                        ]);
                    }
                }
            }

            // 3. Update status order menjadi siap_kirim
            $order->update(['status' => 'siap_kirim']);

            DB::commit();
            return redirect()->route('produksi.riwayat')->with('success', 'Produksi berhasil diselesaikan dan stok gudang telah diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses produksi: ' . $e->getMessage());
        }
    }

    public function riwayat()
    {
        // PERBAIKAN: Memastikan Eager Loading 'produkMaster' agar Nama & Varian muncul di Blade
        $riwayat = Produksi::with(['produkMaster'])
            ->orderBy('id', 'desc') 
            ->paginate(5)->withQueryString();


        return view('produksi.riwayat', compact('riwayat'));
    }
}