<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran_angsurans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('angsuran_id')->constrained('angsurans')->cascadeOnDelete();
            $table->string('kode_kwitansi')->unique();
            $table->date('tanggal_bayar');
            $table->decimal('pokok_dibayar', 15, 2)->default(0);
            $table->decimal('bunga_dibayar', 15, 2)->default(0);
            $table->decimal('total_bayar', 15, 2);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran_angsurans');
    }
};