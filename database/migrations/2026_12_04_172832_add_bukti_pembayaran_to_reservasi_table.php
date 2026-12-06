<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    // Cek dulu, kalau kolom 'bukti_bayar' BELUM ada, baru buat.
    if (!Schema::hasColumn('reservasi', 'bukti_bayar')) {
        Schema::table('reservasi', function (Blueprint $table) {
            $table->string('bukti_bayar')->nullable()->after('status');
        });
    }
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservasi', function (Blueprint $table) {
            $table->dropColumn('bukti_bayar');
        });
    }
};