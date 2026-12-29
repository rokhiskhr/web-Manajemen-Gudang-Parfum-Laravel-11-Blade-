<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produksi extends Model
{
    protected $table = 'produksi';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'id_produk',
        'id_order',
        'jumlah',
        'tgl_produksi',
        'jenis_produksi',
    ];

    /**
     * Relasi ke Tabel Order
     */
    public function order()
    {
        return $this->belongsTo(Order::class, 'id_order', 'id');
    }

    /**
     * PERBAIKAN: Relasi ke Master Produk (tabel: nama_produk)
     * Ini yang dipanggil di Controller: with(['produkMaster'])
     */
    public function produkMaster()
    {
        return $this->belongsTo(ProdukMaster::class, 'id_produk', 'id');
    }

    /**
     * Relasi lama (opsional, tetap dipertahankan jika ada file lain yang memanggil)
     */
    public function produk()
    {
        return $this->belongsTo(ProdukMaster::class, 'id_produk', 'id');
    }
}