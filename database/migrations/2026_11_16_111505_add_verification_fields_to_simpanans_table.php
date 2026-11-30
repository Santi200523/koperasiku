<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('simpanans', function (Blueprint $table) {
            $table->string('kode_transaksi')->nullable()->unique();
            $table->text('keterangan')->nullable();
            $table->foreignId('diverifikasi_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->timestamp('dibatalkan_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('simpanans', function (Blueprint $table) {
            $table->dropForeign(['diverifikasi_oleh']);
            $table->dropUnique(['kode_transaksi']);
            $table->dropColumn([
                'kode_transaksi',
                'keterangan',
                'diverifikasi_oleh',
                'catatan_verifikasi',
                'diverifikasi_pada',
                'dibatalkan_pada',
            ]);
        });
    }
};