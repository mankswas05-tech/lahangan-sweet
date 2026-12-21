
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Admin
        Schema::create('admin', function (Blueprint $table) {
            $table->increments('id_admin');
            $table->string('nama', 100);
            $table->string('email', 100)->unique();
            $table->string('no_hp', 15);
            $table->string('password', 255);
            $table->timestamp('created_at')->useCurrent();
        });

        // Tabel Pengunjung
        Schema::create('pengunjung', function (Blueprint $table) {
            $table->increments('id_pengunjung');
            $table->string('nama', 100);
            $table->string('email', 100)->unique();
            $table->string('no_hp', 15);
            $table->string('password', 255);
            $table->timestamp('created_at')->useCurrent();
        });

        // Tabel Camping
        Schema::create('camping', function (Blueprint $table) {
            $table->increments('id_camping');
            $table->string('nama_camping', 100);
            $table->decimal('harga_tiket', 10, 2);
            $table->decimal('harga_sewa_tenda', 10, 2);
            $table->integer('kapasitas_tenda');
            $table->integer('orang_per_tenda');
            $table->text('fasilitas');
            $table->timestamp('created_at')->useCurrent();
        });

        // Tabel Reservasi
        Schema::create('reservasi', function (Blueprint $table) {
            $table->increments('id_reservasi');

            $table->unsignedInteger('id_pengunjung');
            $table->unsignedInteger('id_camping');

            $table->date('tanggal_checkin');
            $table->date('tanggal_checkout');
            $table->string('jenis_tenda', 20);
            $table->integer('jumlah_tenda_sewa')->default(0);
            $table->integer('jumlah_orang');
            $table->string('status', 50)->default('Menunggu');
            $table->decimal('total_harga', 10, 2);
            $table->decimal('jumlah_dp', 10, 2)->default(0);

            $table->timestamp('created_at')->useCurrent();

            $table->foreign('id_pengunjung')
                ->references('id_pengunjung')
                ->on('pengunjung')
                ->restrictOnDelete();

            $table->foreign('id_camping')
                ->references('id_camping')
                ->on('camping')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
        Schema::dropIfExists('camping');
        Schema::dropIfExists('pengunjung');
        Schema::dropIfExists('admin');
    }
};
