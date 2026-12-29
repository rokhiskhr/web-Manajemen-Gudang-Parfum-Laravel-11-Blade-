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
        // 1. Antrean Order dari Admin (Status: pending)
        $orders = Order::with(['customer', 'details.produkMaster'])
            ->where('status', 'pending')
            ->orderBy('tanggal', 'desc')
            ->get();

        // 2. Dashboard Produksi (Status: produksi)
        $prosesProduksi = Order::with(['customer', 'details.produkMaster'])
            ->where('status', 'produksi')
            ->get();

        // 3. Produk Masuk / Verifikasi Gudang (Status: selesai_produksi)
        $produkMasuk = Order::with(['customer', 'details.produkMaster'])
            ->where('status', 'selesai_produksi')
            ->get();

        $stokMaterial = Material::where('kategori', 'material')->sum('stok');
        $stokProduk   = Material::where('kategori', 'produk jadi')->sum('stok');
        $stokMenipis  = Material::where('kategori', 'material')->where('stok', '<', 10)->get();

        $chartLabels = ['Bahan Mentah', 'Produk Jadi'];
        $chartData   = [$stokMaterial, $stokProduk];

        return view('gudang.dashboard', compact(
            'orders',
            'prosesProduksi',
            'produkMasuk',
            'stokMaterial',
            'stokProduk',
            'stokMenipis',
            'chartLabels',
            'chartData'
        ));
    }

    public function ambilStok(Request $request, $id)
    {
        $order = Order::with('details.produkMaster')->findOrFail($id);

        try {
            DB::beginTransaction();
            foreach ($order->details as $detail) {
                $master = $detail->produkMaster;
                if (!$master) continue;

                $varian = strtoupper(trim($master->varian_produk));

                // Cari Bibit (Cair) & Botol (Padat) berdasarkan kategori 'material'
                $bibit = Material::where('kategori', 'material')
                    ->where('jenis_bahan', 'cair')
                    ->where(DB::raw('UPPER(varian)'), $varian)
                    ->first();

                $botol = Material::where('kategori', 'material')
                    ->where('jenis_bahan', 'padat')
                    ->where(DB::raw('UPPER(varian)'), $varian)
                    ->first();

                if (!$bibit || !$botol) {
                    throw new \Exception("Gagal! Stok bahan mentah untuk varian '$varian' tidak ditemukan di database.");
                }

                $qty = (float) $detail->jumlah;

                // Cek ketersediaan stok fisik
                if ($bibit->stok < ($qty * 0.1) || $botol->stok < $qty) {
                    throw new \Exception("Gagal! Stok '$varian' tidak mencukupi untuk produksi.");
                }

                // Potong stok bahan mentah
                $bibit->decrement('stok', ($qty * 0.1));
                $botol->decrement('stok', $qty);
            }

            // Update status ke 'produksi' agar muncul di dashboard produksi
            $order->update(['status' => 'produksi']);

            DB::commit();
            return back()->with('success', 'Berhasil ambil stok! Order kini diproses di Produksi.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
    
    // TAHAP 2: Produksi Selesai (Trigger untuk Dashboard Produksi)
    public function selesaiProduksi($id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => 'selesai_produksi']);
        return back()->with('success', 'Produksi Selesai! Menunggu konfirmasi masuk gudang.');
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
