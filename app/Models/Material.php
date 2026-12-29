<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Material extends Model
{
    protected $table = 'master_material';
    protected $primaryKey = 'id';
    public $incrementing = false; // Karena primary key 'id' menggunakan string (MAT-XXXX)
    protected $keyType = 'string';
    public $timestamps = false; // Tabel master_material tidak memiliki created_at/updated_at

    protected $fillable = [
        'id',
        'id_supplier',
        'nama_barang',
        'satuan',
        'stok',
        'jenis_bahan', // Menyimpan Cair/Padat
        'kategori',    // Menyimpan cair/padat
        'varian'
    ];

    /**
     * Relasi ke model Supplier
     * Memungkinkan Anda memanggil $material->supplier->nama_sup
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id');
    }
}