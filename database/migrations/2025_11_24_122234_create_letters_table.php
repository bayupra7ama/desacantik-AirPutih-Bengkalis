<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('letters', function (Blueprint $table) {
            $table->id();

            // Jenis surat
            $table->enum('type', ['sktm', 'domisili', 'pengantar_ktpkk']);

            // Data umum pemohon
            $table->string('name');
            $table->string('nik');
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->string('agama')->nullable();
            $table->string('status')->nullable(); // Belum Kawin / Kawin / Cerai
            $table->string('pekerjaan')->nullable();
            $table->text('alamat');

            // Data khusus (berbeda tiap jenis surat)
            $table->json('details')->nullable();

            // Tanda tangan base64
            $table->longText('signature')->nullable();

            // Status surat (digunakan admin)
            $table->enum('status_surat', ['pending', 'diproses', 'selesai', 'ditolak'])->default('pending');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('letters');
    }
};
