<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'master_customer'; 
    
    // Menentukan primary key
    protected $primaryKey = 'id';
    
    // Karena ID adalah VARCHAR(20) (String) dan diisi manual
    public $incrementing = false;
    protected $keyType = 'string';
    
    // Nonaktifkan timestamps karena tabel tidak memiliki kolom created_at/updated_at
    public $timestamps = false;

    protected $fillable = [
        'id',
        'nama',
        'alamat',
        'no_hp',
    ];

    /**
     * Relasi ke tabel Order
     * Gunakan tipe data kembalian HasMany untuk kejelasan kode
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'id_customer', 'id');
    }
}