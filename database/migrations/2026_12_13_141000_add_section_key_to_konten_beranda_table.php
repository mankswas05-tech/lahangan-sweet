<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('konten_beranda', function (Blueprint $table) {
            $table->string('section_key', 100)->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('konten_beranda', function (Blueprint $table) {
            $table->dropUnique(['section_key']);
            $table->dropColumn('section_key');
        });
    }
};
