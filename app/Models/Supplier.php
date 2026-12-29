<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'master_supplier';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'nama_sup',
    ];

    public function bahanMasuk()
    {
        return $this->hasMany(BahanMasuk::class, 'id_sup', 'id');
    }
}
