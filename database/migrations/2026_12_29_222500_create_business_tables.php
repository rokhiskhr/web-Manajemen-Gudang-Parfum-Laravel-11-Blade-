<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('master_supplier')) {
            Schema::create('master_supplier', function (Blueprint $table) {
                $table->string('id', 20)->primary();
                $table->string('nama_sup');
            });
        }

        if (! Schema::hasTable('master_material')) {
            Schema::create('master_material', function (Blueprint $table) {
                $table->string('id', 20)->primary();
                $table->string('id_supplier', 20)->index();
                $table->string('nama_barang');
                $table->string('satuan', 50);
                $table->decimal('stok', 12, 3)->default(0);
                $table->string('jenis_bahan', 50);
                $table->string('kategori', 50);
                $table->string('varian')->nullable();
            });
        }

        if (! Schema::hasTable('master_customer')) {
            Schema::create('master_customer', function (Blueprint $table) {
                $table->string('id', 20)->primary();
                $table->string('nama');
                $table->text('alamat');
                $table->string('no_hp', 20);
            });
        }

        if (! Schema::hasTable('nama_produk')) {
            Schema::create('nama_produk', function (Blueprint $table) {
                $table->string('id', 20)->primary();
                $table->string('nama');
                $table->string('varian_produk');
            });
        }

        if (! Schema::hasTable('order')) {
            Schema::create('order', function (Blueprint $table) {
                $table->string('id', 20)->primary();
                $table->string('id_customer', 20)->index();
                $table->string('status', 50);
                $table->dateTime('tanggal');
            });
        }

        if (! Schema::hasTable('detail_order')) {
            Schema::create('detail_order', function (Blueprint $table) {
                $table->string('id', 32)->primary();
                $table->string('id_order', 20)->index();
                $table->string('id_produk', 20)->index();
                $table->unsignedInteger('jumlah');
            });
        }

        if (! Schema::hasTable('bahan_masuk')) {
            Schema::create('bahan_masuk', function (Blueprint $table) {
                $table->string('id', 20)->primary();
                $table->string('no_nota', 100);
                $table->string('id_sup', 20)->index();
                $table->date('tanggal');
            });
        }

        if (! Schema::hasTable('detail_bahan_masuk')) {
            Schema::create('detail_bahan_masuk', function (Blueprint $table) {
                $table->string('id', 32)->primary();
                $table->string('id_bahan_masuk', 20)->index();
                $table->string('id_material', 20)->index();
                $table->unsignedInteger('jumlah');
            });
        }

        if (! Schema::hasTable('bahan_keluar')) {
            Schema::create('bahan_keluar', function (Blueprint $table) {
                $table->string('id', 20)->primary();
                $table->string('id_material', 20)->index();
                $table->string('id_order', 20)->index();
                $table->unsignedInteger('jumlah');
            });
        }

        if (! Schema::hasTable('produksi')) {
            Schema::create('produksi', function (Blueprint $table) {
                $table->string('id', 20)->primary();
                $table->string('id_produk', 20)->index();
                $table->string('id_order', 20)->index();
                $table->unsignedInteger('jumlah');
                $table->date('tgl_produksi');
                $table->string('jenis_produksi', 50);
            });
        }
    }

    public function down(): void
    {
        // These tables may contain legacy data; rollback must not remove them.
    }
};
