<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lahan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_lahan', 20)->unique();
            $table->string('nama_lahan', 200)->nullable();
            $table->enum('jenis_lahan', ['Sawah', 'Tegal', 'Pekarangan', 'Hutan', 'Kebun', 'Ladang', 'Tambak', 'Lainnya'])->nullable();
            $table->float('luas')->nullable();
            $table->string('satuan_luas', 10)->default('m2');
            $table->text('alamat')->nullable();
            $table->string('dusun', 50)->nullable();
            $table->string('rt', 3)->nullable();
            $table->string('rw', 3)->nullable();
            $table->enum('status_kepemilikan', ['Milik Desa', 'Milik Negara', 'Milik Adat', 'Sengketa'])->nullable();
            $table->string('no_sertifikat', 50)->nullable();
            $table->date('tanggal_perolehan')->nullable();
            $table->decimal('nilai_perolehan', 15, 2)->nullable();
            $table->text('penggunaan_saat_ini')->nullable();
            $table->string('batas_utara', 100)->nullable();
            $table->string('batas_timur', 100)->nullable();
            $table->string('batas_selatan', 100)->nullable();
            $table->string('batas_barat', 100)->nullable();
            $table->string('titik_koordinat', 100)->nullable();
            $table->string('foto', 255)->nullable();
            $table->string('dokumen', 255)->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lahan');
    }
};
