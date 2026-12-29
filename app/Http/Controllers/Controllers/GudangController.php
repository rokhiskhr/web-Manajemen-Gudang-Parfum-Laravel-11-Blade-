<?php

namespace App\Http\Controllers;

use App\Models\BahanMasuk;
use App\Models\Order;
use App\Models\DetailBahanMasuk;
use App\Models\Material;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GudangController extends Controller
{
    public function dashboard()
    {
        // Menampilkan Order Customer
        // PERBAIKAN: Memastikan relasi produkMaster dimuat agar Nama & Varian muncul
        $orders = Order::with(['customer', 'details.produkMaster'])
            ->orderBy('tanggal', 'desc')
            ->get();

        // PERBAIKAN: Menggunakan kategori terbaru 'cair' & 'padat'
        $totalMaterial = Material::whereIn('kategori', ['cair', 'padat'])->count();
        $stokMaterial  = Material::whereIn('kategori', ['cair', 'padat'])->sum('stok');
        $stokProduk    = Material::where('kategori', 'produk jadi')->sum('stok');

        $stokMenipis = Material::where('stok', '<=', 10)
            ->orderBy('stok')
            ->get();

        $chartLabels = ['Bahan Mentah', 'Produk Jadi'];
        $chartData   = [$stokMaterial, $stokProduk];

        return view('gudang.dashboard', compact(
            'orders',
            'totalMaterial',
            'stokMaterial',
            'stokProduk',
            'stokMenipis',
            'chartLabels',
            'chartData'
        ));
    }

    public function mulaiProduksi($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'produksi';
        $order->save();

        return back()->with('success', 'Order sedang diproses dalam produksi.');
    }

    // =========================
    // ORDER CUSTOMER
    // =========================
    public function bahanMasukMaterialIndex()
    {
        $materials = Material::all();
        $suppliers = Supplier::all();
        $bahanMasuk = BahanMasuk::orderBy('tanggal', 'desc')->get();
        // PERBAIKAN: Menggunakan relasi produkMaster
        $orders = Order::with(['customer', 'details.produkMaster'])
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('gudang.bahan_masuk.material', compact('materials', 'suppliers', 'orders', 'bahanMasuk'));
    }

    public function ambilStok(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            // Ambil order beserta detail dan info produknya
            $order = Order::with('details.produkMaster')->findOrFail($id);

            foreach ($order->details as $detail) {
                // Ambil varian dari produk yang dipesan (misal: LONDON atau BACARAT)
                $varian = $detail->produkMaster->varian_produk;

                // 1. Cari Material BIBIT dengan Varian yang sama
                $bibit = Material::where('nama_barang', 'BIBIT')
                    ->where('varian', $varian)
                    ->first();

                // 2. Cari Material BOTOL dengan Varian yang sama
                $botol = Material::where('nama_barang', 'BOTOL')
                    ->where('varian', $varian)
                    ->first();

                // VALIDASI BIBIT
                if (!$bibit) {
                    throw new \Exception("Gagal: Material BIBIT varian $varian tidak ditemukan di gudang!");
                }
                $kebutuhanBibit = $detail->jumlah * 0.100;
                if ($bibit->stok < $kebutuhanBibit) {
                    throw new \Exception("Stok tidak cukup: BIBIT $varian tersisa " . number_format($bibit->stok, 3) . " kg");
                }

                // VALIDASI BOTOL
                if (!$botol) {
                    throw new \Exception("Gagal: Material BOTOL varian $varian tidak ditemukan di gudang!");
                }
                if ($botol->stok < $detail->jumlah) {
                    throw new \Exception("Stok tidak cukup: BOTOL $varian tersisa " . $botol->stok . " dus");
                }

                // JIKA SEMUA OK, BARU POTONG STOK
                $bibit->decrement('stok', $kebutuhanBibit);
                $botol->decrement('stok', $detail->jumlah);
            }

            // Update status order menjadi produksi
            $order->update(['status' => 'produksi']);

            DB::commit();
            return back()->with('success', 'Berhasil! Stok Bibit dan Botol telah dikurangi.');
        } catch (\Exception $e) {
            DB::rollBack();
            // Menampilkan pesan error spesifik jika stok tidak ada/tidak cukup
            return back()->with('error', $e->getMessage());
        }
    }

    public function bahanMasukMaterialStore(Request $request)
    {
        $request->validate([
            'id'                    => 'required|string',
            'no_nota'               => 'required|string',
            'id_sup'                => 'required|string',
            'tanggal'               => 'required|date',
            'detail'                => 'required|array',
            'detail.*.id_material'  => 'required|string',
            'detail.*.jumlah'       => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            BahanMasuk::create([
                'id'      => $request->id,
                'no_nota' => $request->no_nota,
                'id_sup'  => $request->id_sup,
                'tanggal' => $request->tanggal,
            ]);

            foreach ($request->detail as $item) {
                if (empty($item['id_material']) || empty($item['jumlah'])) {
                    continue;
                }

                DetailBahanMasuk::create([
                    'id'             => uniqid(),
                    'id_bahan_masuk' => $request->id,
                    'id_material'    => $item['id_material'],
                    'jumlah'         => $item['jumlah'],
                ]);

                Material::where('id', $item['id_material'])->increment('stok', $item['jumlah']);
            }
        });

        return back()->with('success', 'Bahan material masuk berhasil disimpan dan stok diperbarui.');
    }

    public function orderDestroy($id)
    {
        try {
            $order = Order::findOrFail($id);
            $order->delete();

            return back()->with('success', 'Antrean order berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    public function orderForceDelete($id)
    {
        $order = Order::findOrFail($id);
        // Langsung hapus dari database agar benar-benar hilang
        $order->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus permanen.');
    }

    // =========================
    // BAHAN MASUK DARI PRODUKSI
    // =========================
    public function konfirmasiProduksiIndex()
    {
        $suppliers = Supplier::all();
        $materials = Material::all();
        $bahanMasuk = BahanMasuk::orderBy('tanggal', 'desc')->get();
        // PERBAIKAN: Menggunakan relasi produkMaster
        $orders = Order::with(['customer', 'details.produkMaster'])
            ->where('status', 'produksi')
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('gudang.bahan_masuk.index', compact('orders', 'suppliers', 'materials', 'bahanMasuk'));
    }


    public function konfirmasiProduksiStore(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            // PERBAIKAN: Menggunakan relasi produkMaster
            $order = Order::with('details.produkMaster')->findOrFail($id);

            foreach ($order->details as $detail) {
                $produk = Material::where('id', $detail->id_produk)->first();

                if ($produk) {
                    $produk->increment('stok', $detail->jumlah);
                }
            }

            $order->update(['status' => 'siap_kirim']); // Konsistensi penamaan status

            DB::commit();
            return redirect()->route('gudang.dashboard')->with('success', 'Produk dikonfirmasi! Stok bertambah.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal konfirmasi: ' . $e->getMessage());
        }
    }

    public function konfirmasiSelesaiProduksi(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $order = Order::with('details')->findOrFail($id);

            foreach ($order->details as $detail) {
                $produk = Material::find($detail->id_produk);
                if ($produk) {
                    $produk->increment('stok', $detail->jumlah);
                }
            }

            $order->update(['status' => 'siap_kirim']);

            DB::commit();
            return back()->with('success', 'Barang diverifikasi! Stok produk jadi telah bertambah.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal konfirmasi: ' . $e->getMessage());
        }
    }

    // === STOK BAHAN MENTAH (DENGAN FILTER TAB) ===
    public function stokBahan(Request $request)
    {
        // Ambil parameter filter dari URL (default: semua)
        $filter = $request->query('filter', 'semua');

        // Query dasar mengambil kategori cair dan padat
        $query = Material::with('supplier')->orderBy('nama_barang');

        // Logika filter navigasi
        if ($filter == 'bibit') {
            $query->where('kategori', 'cair');
        } elseif ($filter == 'botol') {
            $query->where('kategori', 'padat');
        } else {
            $query->whereIn('kategori', ['cair', 'padat']);
        }

        $materials = $query->get();

        return view('gudang.stok.bahan', compact('materials'));
    }

    // === STOK PRODUK JADI ===
    public function stokProduk()
    {
        $materials = Material::where('kategori', 'produk jadi')
            ->orderBy('nama_barang')
            ->get();

        return view('gudang.stok.produk', compact('materials'));
    }
}
