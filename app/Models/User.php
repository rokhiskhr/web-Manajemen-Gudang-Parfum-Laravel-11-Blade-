<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    // pakai tabel lama master_users
    protected $table = 'master_users';
    protected $primaryKey = 'id';

    // karena id di master_users bertipe char(15) dan bukan auto_increment
    public $incrementing = false;
    protected $keyType = 'string';

    public $timestamps = false;

    /**
     * Kolom yang boleh diisi mass assignment.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'username',
        'password',
        'level',
        'status',
    ];

    /**
     * Kolom yang disembunyikan saat serialize.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Cast atribut.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // kalau nanti ada kolom datetime, bisa ditambah di sini
            'password' => 'hashed', // pakai hashing bawaan Laravel
        ];
    }
}
