<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembayaran_angsurans', function (Blueprint $table) {
            $table->string('status', 30)->default('diterima')->after('total_bayar');
        });
    }

    public function down(): void
    {
        Schema::table('pembayaran_angsurans', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};