<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailOrder extends Model
{
    protected $table = 'detail_order';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'id_order',
        'id_produk',
        'jumlah',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'id_order', 'id');
    }

    /**
     * Relasi ke Master Produk (Tabel: nama_produk)
     * Digunakan untuk mengambil Nama Brand dan Varian Produk Jadi
     */
    public function produkMaster()
    {
        return $this->belongsTo(ProdukMaster::class, 'id_produk', 'id');
    }

    /**
     * Relasi ke Material (Tabel: master_material)
     * Tetap dipertahankan jika Anda masih membutuhkan referensi ke stok material
     */
    public function produk()
    {
        return $this->belongsTo(Material::class, 'id_produk', 'id');
    }

    public function material()
    {
        return $this->belongsTo(Material::class, 'id_produk');
    }
}