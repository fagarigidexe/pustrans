<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('berita', 'tipe')) {
            Schema::table('berita', function (Blueprint $table) {
                $table->string('tipe', 20)->default('umum')->after('isi');
            });
        } else {
            DB::statement('ALTER TABLE `berita` MODIFY `tipe` VARCHAR(20) NOT NULL');
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('berita', 'tipe')) {
            Schema::table('berita', function (Blueprint $table) {
                $table->dropColumn('tipe');
            });
        }
    }
};
