<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->dropColumns('admin', ['no_hp']);
        $this->dropColumns('pengunjung', ['password']);
        $this->dropColumns('camping', [
            'tarif_sewa_tenda',
            'orang_per_tenda',
            'jam_checkin',
            'jam_checkout',
            'persentase_dp',
        ]);
        $this->dropColumns('reservasi', ['jumlah_dp', 'alasan_pembatalan']);
        $this->dropColumns('pembayaran', ['updated_at', 'alasan_penolakan']);
    }

    public function down(): void
    {
        throw new RuntimeException('This migration drops legacy data and cannot be rolled back without restoring a database backup.');
    }

    private function dropColumns(string $tableName, array $columns): void
    {
        $existingColumns = array_values(array_filter(
            $columns,
            fn (string $column) => Schema::hasColumn($tableName, $column)
        ));

        if ($existingColumns !== []) {
            Schema::table($tableName, function (Blueprint $table) use ($existingColumns) {
                $table->dropColumn($existingColumns);
            });
        }
    }
};
