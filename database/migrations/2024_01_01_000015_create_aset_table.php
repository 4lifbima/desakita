<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_aset', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori', 100);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('aset', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->nullable()->constrained('kategori_aset');
            $table->string('kode_aset', 20)->unique();
            $table->string('nama_aset', 200);
            $table->enum('jenis', ['Tanah', 'Bangunan', 'Kendaraan', 'Peralatan', 'Inventaris', 'Lainnya'])->nullable();
            $table->date('tanggal_perolehan')->nullable();
            $table->decimal('nilai_perolehan', 15, 2)->nullable();
            $table->decimal('nilai_buku', 15, 2)->nullable();
            $table->enum('kondisi', ['Baik', 'Rusak Ringan', 'Rusak Berat'])->default('Baik');
            $table->text('lokasi')->nullable();
            $table->float('luas')->nullable();
            $table->string('satuan', 20)->nullable();
            $table->integer('jumlah')->default(1);
            $table->text('keterangan')->nullable();
            $table->enum('status', ['Tersedia', 'Digunakan', 'Dipinjam', 'Rusak', 'Dihapuskan'])->default('Tersedia');
            $table->string('foto', 255)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        Schema::create('penggunaan_aset', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aset_id')->constrained('aset')->onDelete('cascade');
            $table->string('pengguna', 100)->nullable();
            $table->string('departemen', 100)->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->text('keperluan')->nullable();
            $table->enum('status', ['Aktif', 'Selesai'])->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penggunaan_aset');
        Schema::dropIfExists('aset');
        Schema::dropIfExists('kategori_aset');
    }
};
