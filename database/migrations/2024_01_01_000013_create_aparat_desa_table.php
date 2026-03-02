<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aparat_desa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penduduk_id')->unique()->nullable()->constrained('penduduk')->onDelete('cascade');
            $table->string('jabatan', 100);
            $table->string('pangkat', 50)->nullable();
            $table->string('golongan', 20)->nullable();
            $table->string('nomor_sk', 50)->nullable();
            $table->date('tanggal_sk')->nullable();
            $table->date('tanggal_pelantikan')->nullable();
            $table->date('masa_jabatan_mulai')->nullable();
            $table->date('masa_jabatan_selesai')->nullable();
            $table->enum('status', ['Aktif', 'Nonaktif', 'Cuti'])->default('Aktif');
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        Schema::create('riwayat_jabatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aparat_id')->constrained('aparat_desa')->onDelete('cascade');
            $table->string('jabatan', 100)->nullable();
            $table->string('nomor_sk', 50)->nullable();
            $table->date('tanggal_sk')->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_jabatan');
        Schema::dropIfExists('aparat_desa');
    }
};
