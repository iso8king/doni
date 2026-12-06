<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamar', function (Blueprint $table) {
            $table->increments('id_kamar');
            $table->string('nomor_kamar', 20);
            $table->string('tipe_kamar', 50);
            $table->decimal('harga', 12, 2);
            $table->string('status', 30)->default('tersedia');
            $table->text('deskripsi')->nullable();
            $table->string('fasilitas', 255)->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });

        Schema::create('pelanggan', function (Blueprint $table) {
            $table->increments('id_pelanggan');
            $table->unsignedBigInteger('user_id')->nullable()->unique();
            $table->string('nama');
            $table->string('telepon', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->timestamps();
        });

        Schema::create('reservasi', function (Blueprint $table) {
            $table->increments('id_reservasi');
            $table->unsignedInteger('id_pelanggan');
            $table->unsignedInteger('id_kamar');
            $table->date('checkin');
            $table->date('checkout');
            $table->decimal('total', 12, 2);
            $table->string('status', 30)->default('aktif');
            $table->string('bukti_bayar')->nullable();
            $table->timestamps();

            $table->index(['id_kamar', 'checkin', 'checkout']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
        Schema::dropIfExists('pelanggan');
        Schema::dropIfExists('kamar');
    }
};
