<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Normalisasi default role untuk user baru + perbaiki user lama
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('tamu')->change();
        });

        DB::table('users')->where('role', 'pelanggan')->update(['role' => 'tamu']);
    }

    public function down(): void
    {
        //
    }
};
