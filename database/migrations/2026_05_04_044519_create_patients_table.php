<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            // Identitas Dasar
            $table->string('nik', 16)->unique();
            $table->string('nama_lengkap');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            
            // Data Kelahiran & Agama
            $table->string('no_sim')->nullable();
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('agama');
            
            // Data Keluarga
            $table->string('no_paspor')->nullable();
            $table->string('nama_ibu_kandung');
            $table->string('nama_ayah');
            $table->string('kebangsaan');
            
            // Data Personal Lainnya
            $table->string('no_rfid')->nullable();
            $table->string('suku');
            $table->string('golongan_darah');
            $table->string('pendidikan');
            $table->string('pekerjaan');
            
            // Alamat & Kontak
            $table->text('alamat_ktp');
            $table->string('hp_pasien');
            $table->string('hp_keluarga');
            $table->string('kelurahan');
            $table->string('kode_pos');
            $table->string('email')->nullable();
            $table->string('disabilitas');
            $table->string('status_perkawinan');
            $table->text('alamat_domisili');
            
            // System
            $table->string('no_rekam_medis')->unique()->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
