<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_pengaduan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori', 100);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->string('no_tiket', 20)->unique();
            $table->foreignId('penduduk_id')->nullable()->constrained('penduduk');
            $table->foreignId('kategori_id')->nullable()->constrained('kategori_pengaduan');
            $table->string('judul', 200);
            $table->text('isi_pengaduan');
            $table->string('lampiran', 255)->nullable();
            $table->enum('prioritas', ['Rendah', 'Sedang', 'Tinggi', 'Darurat'])->default('Sedang');
            $table->enum('status', ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'])->default('Menunggu');
            $table->text('tanggapan')->nullable();
            $table->foreignId('ditanggapi_oleh')->nullable()->constrained('users');
            $table->timestamp('tanggal_ditanggapi')->nullable();
            $table->timestamps();
        });

        Schema::create('log_pengaduan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengaduan_id')->constrained('pengaduan')->onDelete('cascade');
            $table->string('status', 50)->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_pengaduan');
        Schema::dropIfExists('pengaduan');
        Schema::dropIfExists('kategori_pengaduan');
    }
};
