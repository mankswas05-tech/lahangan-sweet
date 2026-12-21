<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->increments('id_pembayaran');
            $table->unsignedInteger('id_reservasi');
            $table->unsignedInteger('id_admin_verifikator')->nullable();
            $table->string('jenis_pembayaran', 20);
            $table->decimal('jumlah_bayar', 10, 2);
            $table->string('metode_pembayaran', 50);
            $table->string('bukti_transfer', 255);
            $table->string('status_verifikasi', 20);
            $table->dateTime('tanggal_pembayaran');
            $table->timestamps();

            $table->foreign('id_reservasi')
                ->references('id_reservasi')
                ->on('reservasi')
                ->restrictOnDelete();

            $table->foreign('id_admin_verifikator')
                ->references('id_admin')
                ->on('admin')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
