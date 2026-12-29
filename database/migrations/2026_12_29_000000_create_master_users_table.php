<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('master_users')) {
            Schema::create('master_users', function (Blueprint $table) {
                $table->string('id', 15)->primary();
                $table->string('nama');
                $table->string('username')->unique();
                $table->string('email')->nullable()->unique();
                $table->string('password');
                $table->string('level');
                $table->string('status', 1)->default('Y');
                $table->timestamp('email_verified_at')->nullable();
                $table->rememberToken();
            });

            return;
        }

        Schema::table('master_users', function (Blueprint $table) {
            if (! Schema::hasColumn('master_users', 'email')) {
                $table->string('email')->nullable()->unique();
            }

            if (! Schema::hasColumn('master_users', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable();
            }

            if (! Schema::hasColumn('master_users', 'remember_token')) {
                $table->rememberToken();
            }
        });
    }

    public function down(): void
    {
        // Existing master_users tables may contain application data; never drop them.
    }
};
