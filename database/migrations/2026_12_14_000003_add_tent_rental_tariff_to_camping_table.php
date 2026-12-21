<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('camping', function (Blueprint $table) {
            $table->decimal('tarif_sewa_tenda', 10, 2)->default(300000);
        });
    }

    public function down(): void
    {
        Schema::table('camping', function (Blueprint $table) {
            $table->dropColumn('tarif_sewa_tenda');
        });
    }
};
