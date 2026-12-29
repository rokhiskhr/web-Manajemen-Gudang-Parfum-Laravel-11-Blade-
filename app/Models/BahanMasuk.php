<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahanMasuk extends Model
{
    protected $table = 'bahan_masuk';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'no_nota',
        'id_sup',
        'tanggal',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_sup', 'id');
    }

    public function details()
    {
        return $this->hasMany(DetailBahanMasuk::class, 'id_bahan_masuk', 'id');
    }
}
