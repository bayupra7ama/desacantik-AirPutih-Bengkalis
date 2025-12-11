<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('keluargas', function (Blueprint $table) {
            $table->string('kode_keluarga_search')->nullable()->index();
        });

        Schema::table('penduduks', function (Blueprint $table) {
            $table->string('nik_search')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('keluargas', function (Blueprint $table) {
            $table->dropColumn('kode_keluarga_search');
        });

        Schema::table('penduduks', function (Blueprint $table) {
            $table->dropColumn('nik_search');
        });
    }
};
