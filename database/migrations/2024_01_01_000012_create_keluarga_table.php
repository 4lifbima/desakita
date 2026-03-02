<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keluarga', function (Blueprint $table) {
            $table->id();
            $table->string('no_kk', 16)->unique();
            $table->foreignId('kepala_keluarga_id')->nullable()->constrained('penduduk');
            $table->text('alamat')->nullable();
            $table->string('rt', 3)->nullable();
            $table->string('rw', 3)->nullable();
            $table->string('dusun', 50)->nullable();
            $table->string('desa', 50)->nullable();
            $table->string('kecamatan', 50)->nullable();
            $table->string('kabupaten', 50)->nullable();
            $table->string('provinsi', 50)->nullable();
            $table->string('kode_pos', 6)->nullable();
            $table->enum('status_tempat_tinggal', ['Milik Sendiri', 'Kontrak', 'Sewa', 'Bebas', 'Dinas', 'Lainnya'])->nullable();
            $table->enum('listrik', ['PLN', 'Non PLN', 'Tidak Ada'])->nullable();
            $table->float('luas_bangunan')->nullable();
            $table->float('luas_tanah')->nullable();
            $table->timestamps();
        });

        Schema::create('hubungan_keluarga', function (Blueprint $table) {
            $table->id();
            $table->foreignId('keluarga_id')->constrained('keluarga')->onDelete('cascade');
            $table->foreignId('penduduk_id')->constrained('penduduk')->onDelete('cascade');
            $table->enum('status_hubungan', ['Kepala Keluarga', 'Istri', 'Anak', 'Cucu', 'Orang Tua', 'Mertua', 'Famili Lain', 'Pembantu'])->nullable();
            $table->timestamps();
            $table->unique(['keluarga_id', 'penduduk_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hubungan_keluarga');
        Schema::dropIfExists('keluarga');
    }
};
