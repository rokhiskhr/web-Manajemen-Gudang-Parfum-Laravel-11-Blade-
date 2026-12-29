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
                $master = $detail->produkMaster;
                $varian = trim($master->varian); // Gunakan trim untuk hapus spasi tak terlihat

                // 1. CARI BIBIT (Kategori Cair)
                // Kita cari yang kategorinya 'cair' DAN namanya mengandung kata varian tersebut
                $bibit = Material::where('kategori', 'cair')
                    ->where(function ($q) use ($varian) {
                        $q->where('nama_barang', 'LIKE', '%' . $varian . '%')
                            ->orWhere('varian', 'LIKE', '%' . $varian . '%');
                    })->first();

                // 2. CARI BOTOL (Kategori Padat)
                $botol = Material::where('kategori', 'padat')
                    ->where(function ($q) use ($varian) {
                        $q->where('nama_barang', 'LIKE', '%' . $varian . '%')
                            ->orWhere('varian', 'LIKE', '%' . $varian . '%');
                    })->first();

                // ERROR HANDLING: Jika Glamor tidak ditemukan, sistem akan BERHENTI di sini
                if (!$bibit) {
                    throw new \Exception("Sistem gagal menemukan BIBIT untuk varian: " . $varian . ". Pastikan di Master Material ada barang kategori 'cair' dengan nama mengandung '" . $varian . "'");
                }

                if (!$botol) {
                    throw new \Exception("Sistem gagal menemukan BOTOL untuk varian: " . $varian);
                }

                // Eksekusi Pengurangan
                $bibit->decrement('stok', $detail->jumlah);
                $botol->decrement('stok', $detail->jumlah);

            }

            $order->update(['status' => 'siap_kirim']);

            DB::commit();
            return redirect()->route('produksi.riwayat')->with('success', 'Produksi Selesai! Stok bahan berkurang & stok produk bertambah.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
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
