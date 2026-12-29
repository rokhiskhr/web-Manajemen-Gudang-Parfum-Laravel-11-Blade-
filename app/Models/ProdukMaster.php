<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukMaster extends Model
{
    protected $table = 'nama_produk';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['id', 'nama', 'varian_produk'];

    // Relasi ke detail order
    public function details()
    {
        return $this->hasMany(DetailOrder::class, 'id_produk', 'id');
    }
}