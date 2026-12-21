<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->renameIfNeeded('admin', 'nama', 'username');
        Schema::table('admin', function (Blueprint $table) {
            $table->timestamp('updated_at')->nullable();
        });
        DB::table('admin')->whereNull('updated_at')->update(['updated_at' => DB::raw('created_at')]);

        $this->renameIfNeeded('pengunjung', 'no_hp', 'no_telepon');
        Schema::table('pengunjung', function (Blueprint $table) {
            $table->timestamp('updated_at')->nullable();
        });
        DB::table('pengunjung')->whereNull('updated_at')->update(['updated_at' => DB::raw('created_at')]);

        $this->renameIfNeeded('camping', 'nama_camping', 'nama_paket');
        $this->renameIfNeeded('camping', 'harga_tiket', 'tarif');
        $this->renameIfNeeded('camping', 'harga_sewa_tenda', 'tarif_sewa_tenda');
        $this->renameIfNeeded('camping', 'fasilitas', 'deskripsi');
        Schema::table('camping', function (Blueprint $table) {
            $table->string('status', 30)->default('Aktif');
            $table->timestamp('updated_at')->nullable();
        });
        DB::table('camping')->whereNull('updated_at')->update(['updated_at' => DB::raw('created_at')]);

        $this->renameIfNeeded('reservasi', 'jumlah_orang', 'jumlah_pengunjung');
        $this->renameIfNeeded('reservasi', 'status', 'status_reservasi');
        $this->renameIfNeeded('reservasi', 'total_harga', 'total_biaya');

        $addedKodeReservasi = ! Schema::hasColumn('reservasi', 'kode_reservasi');
        if ($addedKodeReservasi) {
            Schema::table('reservasi', function (Blueprint $table) {
                $table->string('kode_reservasi', 20)->nullable();
            });
        }

        foreach (DB::table('reservasi')->select('id_reservasi', 'kode_reservasi')->orderBy('id_reservasi')->get() as $reservation) {
            if (! $reservation->kode_reservasi) {
                DB::table('reservasi')
                    ->where('id_reservasi', $reservation->id_reservasi)
                    ->update(['kode_reservasi' => 'LS-'.str_pad((string) $reservation->id_reservasi, 6, '0', STR_PAD_LEFT)]);
            }
        }

        if (! Schema::hasColumn('reservasi', 'id_admin')) {
            Schema::table('reservasi', function (Blueprint $table) {
                $table->unsignedInteger('id_admin')->nullable();
                $table->foreign('id_admin')->references('id_admin')->on('admin')->nullOnDelete();
            });
        }

        if ($addedKodeReservasi) {
            Schema::table('reservasi', function (Blueprint $table) {
                $table->unique('kode_reservasi');
            });
        }

        if (Schema::hasColumn('pembayaran', 'id_admin_verifikator')
            && ! Schema::hasColumn('pembayaran', 'id_admin')) {
            Schema::table('pembayaran', function (Blueprint $table) {
                $table->dropForeign(['id_admin_verifikator']);
            });
            Schema::table('pembayaran', function (Blueprint $table) {
                $table->renameColumn('id_admin_verifikator', 'id_admin');
            });
        }

        if (Schema::hasColumn('pembayaran', 'id_admin')
            && ! collect(Schema::getForeignKeys('pembayaran'))->contains(fn (array $key) => $key['columns'] === ['id_admin'])) {
            Schema::table('pembayaran', function (Blueprint $table) {
                $table->foreign('id_admin')->references('id_admin')->on('admin')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pembayaran', 'id_admin')) {
            Schema::table('pembayaran', function (Blueprint $table) {
                $table->dropForeign(['id_admin']);
            });
            Schema::table('pembayaran', function (Blueprint $table) {
                $table->renameColumn('id_admin', 'id_admin_verifikator');
            });
            Schema::table('pembayaran', function (Blueprint $table) {
                $table->foreign('id_admin_verifikator')
                    ->references('id_admin')
                    ->on('admin')
                    ->nullOnDelete();
            });
        }

        if (Schema::hasColumn('reservasi', 'id_admin')) {
            Schema::table('reservasi', function (Blueprint $table) {
                $table->dropForeign(['id_admin']);
                $table->dropColumn('id_admin');
            });
        }

        $this->renameIfNeeded('reservasi', 'total_biaya', 'total_harga');
        $this->renameIfNeeded('reservasi', 'status_reservasi', 'status');
        $this->renameIfNeeded('reservasi', 'jumlah_pengunjung', 'jumlah_orang');

        $this->renameIfNeeded('camping', 'deskripsi', 'fasilitas');
        $this->renameIfNeeded('camping', 'tarif_sewa_tenda', 'harga_sewa_tenda');
        $this->renameIfNeeded('camping', 'tarif', 'harga_tiket');
        $this->renameIfNeeded('camping', 'nama_paket', 'nama_camping');

        $this->renameIfNeeded('pengunjung', 'no_telepon', 'no_hp');
        $this->renameIfNeeded('admin', 'username', 'nama');
    }

    private function renameIfNeeded(string $table, string $from, string $to): void
    {
        if (Schema::hasColumn($table, $from) && ! Schema::hasColumn($table, $to)) {
            Schema::table($table, function (Blueprint $blueprint) use ($from, $to) {
                $blueprint->renameColumn($from, $to);
            });
        }
    }
};
