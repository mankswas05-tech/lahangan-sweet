<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konten_beranda', function (Blueprint $table) {
            $table->increments('id_konten');
            $table->unsignedInteger('id_admin');
            $table->string('judul', 150);
            $table->text('isi_konten');
            $table->string('gambar', 255);
            $table->string('status_tampil', 20);
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_admin')
                ->references('id_admin')
                ->on('admin')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konten_beranda');
    }
};
