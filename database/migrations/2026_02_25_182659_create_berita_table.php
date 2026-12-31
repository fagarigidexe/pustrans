<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBeritaTable extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('berita', 'tipe')) {
            Schema::table('berita', function (Blueprint $table) {
                $table->string('tipe', 20)->nullable()->after('isi');
            });
        } // ...
    }

    public function down(): void
    {
        Schema::dropIfExists('berita'); // sesuaikan nama tabelnya
    }
}
