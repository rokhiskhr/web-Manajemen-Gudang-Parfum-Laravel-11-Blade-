<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailBahanMasuk extends Model
{
    protected $table = 'detail_bahan_masuk';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'id_bahan_masuk',
        'id_material',
        'jumlah',
    ];

    public function bahanMasuk()
    {
        return $this->belongsTo(BahanMasuk::class, 'id_bahan_masuk', 'id');
    }

    public function material()
    {
        return $this->belongsTo(Material::class, 'id_material', 'id');
    }
}
