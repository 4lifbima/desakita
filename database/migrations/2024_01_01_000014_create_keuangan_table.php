<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_keuangan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori', 100);
            $table->enum('tipe', ['Pemasukan', 'Pengeluaran']);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('keuangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->nullable()->constrained('kategori_keuangan');
            $table->string('kode_transaksi', 20)->unique()->nullable();
            $table->string('nama_transaksi', 200);
            $table->date('tanggal');
            $table->decimal('jumlah', 15, 2);
            $table->string('sumber', 100)->nullable();
            $table->string('penerima', 100)->nullable();
            $table->string('bukti_transfer', 255)->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['Draft', 'Disetujui', 'Ditolak'])->default('Draft');
            $table->foreignId('disetujui_oleh')->nullable()->constrained('users');
            $table->timestamp('tanggal_disetujui')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keuangan');
        Schema::dropIfExists('kategori_keuangan');
    }
};
