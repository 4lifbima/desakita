<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penduduk', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 16)->unique();
            $table->string('no_kk', 16)->nullable();
            $table->string('nama_lengkap', 100);
            $table->string('gelar_depan', 20)->nullable();
            $table->string('gelar_belakang', 20)->nullable();
            $table->string('tempat_lahir', 50)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->enum('golongan_darah', ['A', 'B', 'AB', 'O', 'Tidak Tahu'])->default('Tidak Tahu');
            $table->enum('agama', ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'])->nullable();
            $table->enum('status_perkawinan', ['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'])->default('Belum Kawin');
            $table->string('pekerjaan', 50)->nullable();
            $table->string('pendidikan_terakhir', 50)->nullable();
            $table->string('nama_ibu', 100)->nullable();
            $table->string('nama_ayah', 100)->nullable();
            $table->enum('status_hubungan_keluarga', ['Kepala Keluarga', 'Istri', 'Anak', 'Cucu', 'Orang Tua', 'Mertua', 'Famili Lain', 'Pembantu'])->nullable();
            $table->enum('kewarganegaraan', ['WNI', 'WNA'])->default('WNI');
            $table->string('no_paspor', 50)->nullable();
            $table->string('no_kitas', 50)->nullable();
            $table->text('alamat_ktp')->nullable();
            $table->text('alamat_domisili')->nullable();
            $table->string('rt', 3)->nullable();
            $table->string('rw', 3)->nullable();
            $table->string('dusun', 50)->nullable();
            $table->string('desa', 50)->nullable();
            $table->string('kecamatan', 50)->nullable();
            $table->string('kabupaten', 50)->nullable();
            $table->string('provinsi', 50)->nullable();
            $table->string('kode_pos', 6)->nullable();
            $table->string('no_telepon', 15)->nullable();
            $table->string('email', 100)->nullable();
            $table->enum('status_tinggal', ['Tetap', 'Kontrak', 'Kos'])->default('Tetap');
            $table->enum('cacat_fisik', ['Tidak Ada', 'Tuna Netra', 'Tuna Rungu', 'Tuna Wicara', 'Tuna Daksa', 'Tuna Grahita', 'Lainnya'])->default('Tidak Ada');
            $table->text('penyakit_kronis')->nullable();
            $table->enum('akseptor_kb', ['Ya', 'Tidak'])->default('Tidak');
            $table->string('jenis_kb', 50)->nullable();
            $table->enum('bpjs_kesehatan', ['Ya', 'Tidak'])->default('Tidak');
            $table->string('no_bpjs', 20)->nullable();
            $table->enum('penerima_bansos', ['Ya', 'Tidak'])->default('Tidak');
            $table->string('jenis_bansos', 100)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penduduk');
    }
};
