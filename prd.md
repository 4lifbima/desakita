# 📋 PRODUCT REQUIREMENTS DOCUMENT (PRD)
## Website Desa Kita (DESAKITA)

### 1.0 INFORMASI PRODUK
- **Nama Produk**: DESAKITA (Sistem Informasi Manajemen Desa)
- **Platform**: Website
- **Teknologi**: Laravel 12, Tailwind CSS, jQuery, DataTables, DOMPDF
- **Target Pengguna**: Perangkat Desa, Kepala Desa, Masyarakat

### 2.0 FITUR UTAMA

#### 2.1 Dashboard
- Ringkasan statistik desa
- Grafik perkembangan penduduk
- Notifikasi dan pengumuman
- Kalender kegiatan desa

#### 2.2 Manajemen Penduduk
- CRUD data penduduk dengan fields lengkap
- Import/Export data (Excel/PDF)
- Filter dan pencarian canggih
- Data kependudukan terintegrasi

#### 2.3 Aparat Desa
- Struktur organisasi desa
- Data perangkat desa
- Riwayat jabatan
- Tugas dan wewenang

#### 2.4 Keuangan
- APBDes (Anggaran Pendapatan dan Belanja Desa)
- Realisasi anggaran
- Laporan keuangan bulanan/tahunan
- Grafik keuangan

#### 2.5 Aset & Lahan
- Inventaris aset desa
- Data tanah dan lahan
- Pemetaan aset
- Riwayat penggunaan aset

#### 2.6 Laporan
- Generate laporan otomatis
- Export PDF (DOMPDF)
- Template laporan kustom
- Arsip laporan

#### 2.7 Pengaduan
- Pengaduan masyarakat
- Tracking status pengaduan
- Notifikasi respon
- Kategori pengaduan

#### 2.8 Pengaturan
- Edit profile
- Pengaturan website
- Backup data

#### 2.9 Manajemen User
- Role-based access control
- Hak akses per modul
- Log aktivitas user

### 3.0 DATABASE SCHEMA

```sql
-- Database: desakita

-- 1. TABEL USERS (untuk login dan manajemen user)
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'admin_desa', 'kepala_desa', 'staff', 'masyarakat') DEFAULT 'masyarakat',
    is_active BOOLEAN DEFAULT true,
    last_login TIMESTAMP NULL,
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. TABEL PROFIL (data profil user)
CREATE TABLE profiles (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED UNIQUE,
    nik VARCHAR(16) UNIQUE,
    no_kk VARCHAR(16),
    nama_lengkap VARCHAR(100),
    tempat_lahir VARCHAR(50),
    tanggal_lahir DATE,
    jenis_kelamin ENUM('L', 'P'),
    agama ENUM('Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'),
    status_perkawinan ENUM('Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'),
    pekerjaan VARCHAR(50),
    pendidikan VARCHAR(50),
    alamat TEXT,
    rt VARCHAR(3),
    rw VARCHAR(3),
    dusun VARCHAR(50),
    desa VARCHAR(50),
    kecamatan VARCHAR(50),
    kabupaten VARCHAR(50),
    provinsi VARCHAR(50),
    kode_pos VARCHAR(6),
    no_telepon VARCHAR(15),
    foto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 3. TABEL PENDUDUK (data lengkap penduduk)
CREATE TABLE penduduk (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(16) UNIQUE NOT NULL,
    no_kk VARCHAR(16),
    nama_lengkap VARCHAR(100) NOT NULL,
    gelar_depan VARCHAR(20),
    gelar_belakang VARCHAR(20),
    tempat_lahir VARCHAR(50),
    tanggal_lahir DATE,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    golongan_darah ENUM('A', 'B', 'AB', 'O', 'Tidak Tahu'),
    agama ENUM('Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'),
    status_perkawinan ENUM('Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'),
    pekerjaan VARCHAR(50),
    pendidikan_terakhir VARCHAR(50),
    nama_ibu VARCHAR(100),
    nama_ayah VARCHAR(100),
    status_hubungan_keluarga ENUM('Kepala Keluarga', 'Istri', 'Anak', 'Cucu', 'Orang Tua', 'Mertua', 'Famili Lain', 'Pembantu'),
    kewarganegaraan ENUM('WNI', 'WNA') DEFAULT 'WNI',
    no_paspor VARCHAR(50),
    no_kitas VARCHAR(50),
    alamat_ktp TEXT,
    alamat_domisili TEXT,
    rt VARCHAR(3),
    rw VARCHAR(3),
    dusun VARCHAR(50),
    desa VARCHAR(50),
    kecamatan VARCHAR(50),
    kabupaten VARCHAR(50),
    provinsi VARCHAR(50),
    kode_pos VARCHAR(6),
    no_telepon VARCHAR(15),
    email VARCHAR(100),
    status_tinggal ENUM('Tetap', 'Kontrak', 'Kos'),
    cacat_fisik ENUM('Tidak Ada', 'Tuna Netra', 'Tuna Rungu', 'Tuna Wicara', 'Tuna Daksa', 'Tuna Grahita', 'Lainnya'),
    penyakit_kronis TEXT,
    akseptor_kb ENUM('Ya', 'Tidak') DEFAULT 'Tidak',
    jenis_kb VARCHAR(50),
    bpjs_kesehatan ENUM('Ya', 'Tidak') DEFAULT 'Tidak',
    no_bpjs VARCHAR(20),
    penerima_bansos ENUM('Ya', 'Tidak') DEFAULT 'Tidak',
    jenis_bansos VARCHAR(100),
    created_by BIGINT UNSIGNED,
    updated_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (created_by) REFERENCES users(id),
    FOREIGN KEY (updated_by) REFERENCES users(id)
);

-- 4. TABEL KELUARGA
CREATE TABLE keluarga (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    no_kk VARCHAR(16) UNIQUE NOT NULL,
    kepala_keluarga_id BIGINT UNSIGNED,
    alamat TEXT,
    rt VARCHAR(3),
    rw VARCHAR(3),
    dusun VARCHAR(50),
    desa VARCHAR(50),
    kecamatan VARCHAR(50),
    kabupaten VARCHAR(50),
    provinsi VARCHAR(50),
    kode_pos VARCHAR(6),
    status_tempat_tinggal ENUM('Milik Sendiri', 'Kontrak', 'Sewa', 'Bebas', 'Dinas', 'Lainnya'),
    listrik ENUM('PLN', 'Non PLN', 'Tidak Ada'),
    luas_bangunan FLOAT,
    luas_tanah FLOAT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kepala_keluarga_id) REFERENCES penduduk(id)
);

-- 5. TABEL HUBUNGAN_KELUARGA
CREATE TABLE hubungan_keluarga (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    keluarga_id BIGINT UNSIGNED,
    penduduk_id BIGINT UNSIGNED,
    status_hubungan ENUM('Kepala Keluarga', 'Istri', 'Anak', 'Cucu', 'Orang Tua', 'Mertua', 'Famili Lain', 'Pembantu'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (keluarga_id) REFERENCES keluarga(id) ON DELETE CASCADE,
    FOREIGN KEY (penduduk_id) REFERENCES penduduk(id) ON DELETE CASCADE,
    UNIQUE KEY unique_keluarga_penduduk (keluarga_id, penduduk_id)
);

-- 6. TABEL APARAT_DESA
CREATE TABLE aparat_desa (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    penduduk_id BIGINT UNSIGNED UNIQUE,
    jabatan VARCHAR(100) NOT NULL,
    pangkat VARCHAR(50),
    golongan VARCHAR(20),
    nomor_sk VARCHAR(50),
    tanggal_sk DATE,
    tanggal_pelantikan DATE,
    masa_jabatan_mulai DATE,
    masa_jabatan_selesai DATE,
    status ENUM('Aktif', 'Nonaktif', 'Cuti') DEFAULT 'Aktif',
    keterangan TEXT,
    created_by BIGINT UNSIGNED,
    updated_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (penduduk_id) REFERENCES penduduk(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id),
    FOREIGN KEY (updated_by) REFERENCES users(id)
);

-- 7. TABEL RIWAYAT_JABATAN
CREATE TABLE riwayat_jabatan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    aparat_id BIGINT UNSIGNED,
    jabatan VARCHAR(100),
    nomor_sk VARCHAR(50),
    tanggal_sk DATE,
    tanggal_mulai DATE,
    tanggal_selesai DATE,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (aparat_id) REFERENCES aparat_desa(id) ON DELETE CASCADE
);

-- 8. TABEL KATEGORI_KEUANGAN
CREATE TABLE kategori_keuangan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    tipe ENUM('Pemasukan', 'Pengeluaran') NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 9. TABEL KEUANGAN
CREATE TABLE keuangan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kategori_id BIGINT UNSIGNED,
    kode_transaksi VARCHAR(20) UNIQUE,
    nama_transaksi VARCHAR(200) NOT NULL,
    tanggal DATE NOT NULL,
    jumlah DECIMAL(15,2) NOT NULL,
    sumber VARCHAR(100),
    penerima VARCHAR(100),
    bukti_transfer VARCHAR(255),
    keterangan TEXT,
    status ENUM('Draft', 'Disetujui', 'Ditolak') DEFAULT 'Draft',
    disetujui_oleh BIGINT UNSIGNED,
    tanggal_disetujui TIMESTAMP NULL,
    created_by BIGINT UNSIGNED,
    updated_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori_keuangan(id),
    FOREIGN KEY (disetujui_oleh) REFERENCES users(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    FOREIGN KEY (updated_by) REFERENCES users(id)
);

-- 10. TABEL KATEGORI_ASET
CREATE TABLE kategori_aset (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 11. TABEL ASET
CREATE TABLE aset (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kategori_id BIGINT UNSIGNED,
    kode_aset VARCHAR(20) UNIQUE NOT NULL,
    nama_aset VARCHAR(200) NOT NULL,
    jenis ENUM('Tanah', 'Bangunan', 'Kendaraan', 'Peralatan', 'Inventaris', 'Lainnya'),
    tanggal_perolehan DATE,
    nilai_perolehan DECIMAL(15,2),
    nilai_buku DECIMAL(15,2),
    kondisi ENUM('Baik', 'Rusak Ringan', 'Rusak Berat') DEFAULT 'Baik',
    lokasi TEXT,
    luas FLOAT,
    satuan VARCHAR(20),
    jumlah INT DEFAULT 1,
    keterangan TEXT,
    status ENUM('Tersedia', 'Digunakan', 'Dipinjam', 'Rusak', 'Dihapuskan') DEFAULT 'Tersedia',
    foto VARCHAR(255),
    created_by BIGINT UNSIGNED,
    updated_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori_aset(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    FOREIGN KEY (updated_by) REFERENCES users(id)
);

-- 12. TABEL PENGGUNAAN_ASET
CREATE TABLE penggunaan_aset (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    aset_id BIGINT UNSIGNED,
    pengguna VARCHAR(100),
    departemen VARCHAR(100),
    tanggal_mulai DATE,
    tanggal_selesai DATE,
    keperluan TEXT,
    status ENUM('Aktif', 'Selesai') DEFAULT 'Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (aset_id) REFERENCES aset(id) ON DELETE CASCADE
);

-- 13. TABEL LAHAN
CREATE TABLE lahan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_lahan VARCHAR(20) UNIQUE NOT NULL,
    nama_lahan VARCHAR(200),
    jenis_lahan ENUM('Sawah', 'Tegal', 'Pekarangan', 'Hutan', 'Kebun', 'Ladang', 'Tambak', 'Lainnya'),
    luas FLOAT,
    satuan_luas VARCHAR(10) DEFAULT 'm2',
    alamat TEXT,
    dusun VARCHAR(50),
    rt VARCHAR(3),
    rw VARCHAR(3),
    status_kepemilikan ENUM('Milik Desa', 'Milik Negara', 'Milik Adat', 'Sengketa'),
    no_sertifikat VARCHAR(50),
    tanggal_perolehan DATE,
    nilai_perolehan DECIMAL(15,2),
    penggunaan_saat_ini TEXT,
    batas_utara VARCHAR(100),
    batas_timur VARCHAR(100),
    batas_selatan VARCHAR(100),
    batas_barat VARCHAR(100),
    titik_koordinat VARCHAR(100),
    foto VARCHAR(255),
    dokumen VARCHAR(255),
    keterangan TEXT,
    created_by BIGINT UNSIGNED,
    updated_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id),
    FOREIGN KEY (updated_by) REFERENCES users(id)
);

-- 14. TABEL KATEGORI_PENGADUAN
CREATE TABLE kategori_pengaduan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 15. TABEL PENGADUAN
CREATE TABLE pengaduan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    no_tiket VARCHAR(20) UNIQUE NOT NULL,
    penduduk_id BIGINT UNSIGNED,
    kategori_id BIGINT UNSIGNED,
    judul VARCHAR(200) NOT NULL,
    isi_pengaduan TEXT NOT NULL,
    lampiran VARCHAR(255),
    prioritas ENUM('Rendah', 'Sedang', 'Tinggi', 'Darurat') DEFAULT 'Sedang',
    status ENUM('Menunggu', 'Diproses', 'Selesai', 'Ditolak') DEFAULT 'Menunggu',
    tanggapan TEXT,
    ditanggapi_oleh BIGINT UNSIGNED,
    tanggal_ditanggapi TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (penduduk_id) REFERENCES penduduk(id),
    FOREIGN KEY (kategori_id) REFERENCES kategori_pengaduan(id),
    FOREIGN KEY (ditanggapi_oleh) REFERENCES users(id)
);

-- 16. TABEL LOG_PENGADUAN
CREATE TABLE log_pengaduan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pengaduan_id BIGINT UNSIGNED,
    status VARCHAR(50),
    keterangan TEXT,
    user_id BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pengaduan_id) REFERENCES pengaduan(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- 17. TABEL LAPORAN
CREATE TABLE laporan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    jenis_laporan ENUM('Penduduk', 'Keuangan', 'Aset', 'Lahan', 'Pengaduan', 'Kegiatan', 'Lainnya'),
    periode_mulai DATE,
    periode_selesai DATE,
    file_path VARCHAR(255),
    parameter TEXT,
    created_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- 18. TABEL KEGIATAN
CREATE TABLE kegiatan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kegiatan VARCHAR(200) NOT NULL,
    tanggal_mulai DATE,
    tanggal_selesai DATE,
    tempat VARCHAR(200),
    penyelenggara VARCHAR(100),
    anggaran DECIMAL(15,2),
    sumber_dana VARCHAR(100),
    deskripsi TEXT,
    foto VARCHAR(255),
    status ENUM('Rencana', 'Berlangsung', 'Selesai', 'Batal') DEFAULT 'Rencana',
    created_by BIGINT UNSIGNED,
    updated_by BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id),
    FOREIGN KEY (updated_by) REFERENCES users(id)
);

-- 19. TABEL LOG_AKTIVITAS
CREATE TABLE log_aktivitas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED,
    aksi VARCHAR(50),
    modul VARCHAR(50),
    data_id BIGINT UNSIGNED,
    keterangan TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- 20. TABEL SETTINGS
CREATE TABLE settings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    key VARCHAR(100) UNIQUE NOT NULL,
    value TEXT,
    tipe VARCHAR(20) DEFAULT 'text',
    kategori VARCHAR(50) DEFAULT 'umum',
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert data awal
INSERT INTO `kategori_keuangan` (`nama_kategori`, `tipe`, `deskripsi`) VALUES
('Dana Desa', 'Pemasukan', 'Dana transfer dari pemerintah pusat'),
('Alokasi Dana Desa', 'Pemasukan', 'ADD dari pemerintah kabupaten'),
('PADes', 'Pemasukan', 'Pendapatan Asli Desa'),
('Bantuan Provinsi', 'Pemasukan', 'Bantuan dari pemerintah provinsi'),
('Bantuan Kabupaten', 'Pemasukan', 'Bantuan dari pemerintah kabupaten'),
('Belanja Pegawai', 'Pengeluaran', 'Gaji dan honor perangkat desa'),
('Belanja Barang', 'Pengeluaran', 'Pembelian barang dan jasa'),
('Belanja Modal', 'Pengeluaran', 'Pembangunan infrastruktur'),
('Belanja Sosial', 'Pengeluaran', 'Bantuan sosial dan bansos');

INSERT INTO `kategori_pengaduan` (`nama_kategori`, `deskripsi`) VALUES
('Infrastruktur', 'Pengaduan terkait jalan, jembatan, drainase, dll'),
('Pelayanan Publik', 'Pengaduan terkait pelayanan administrasi'),
('Lingkungan', 'Pengaduan terkait kebersihan dan lingkungan'),
('Keamanan', 'Pengaduan terkait keamanan dan ketertiban'),
('Sosial', 'Pengaduan terkait masalah sosial'),
('Lainnya', 'Pengaduan kategori lainnya');

INSERT INTO `settings` (`key`, `value`, `tipe`, `kategori`, `deskripsi`) VALUES
('nama_desa', 'Desa Kita', 'text', 'umum', 'Nama Desa'),
('kecamatan', 'Kecamatan Contoh', 'text', 'umum', 'Nama Kecamatan'),
('kabupaten', 'Kabupaten Contoh', 'text', 'umum', 'Nama Kabupaten'),
('provinsi', 'Provinsi Contoh', 'text', 'umum', 'Nama Provinsi'),
('kode_pos', '12345', 'text', 'umum', 'Kode Pos'),
('alamat_kantor', 'Jl. Contoh No. 1', 'textarea', 'umum', 'Alamat Kantor Desa'),
('telepon', '021-1234567', 'text', 'umum', 'Nomor Telepon Kantor'),
('email', 'desa@example.com', 'email', 'umum', 'Email Desa'),
('website', 'https://desa.example.com', 'text', 'umum', 'Website Desa'),
('logo', 'logo.png', 'file', 'umum', 'Logo Desa'),
('foto_kepala_desa', 'kades.png', 'file', 'umum', 'Foto Kepala Desa'),
('nama_kepala_desa', '', 'text', 'umum', 'Nama Kepala Desa'),
('nip_kepala_desa', '', 'text', 'umum', 'NIP Kepala Desa');
```

Sekarang saya akan memberikan kode untuk setiap bagian penting:

## 1. FILE MIGRATION (database/migrations)

```php
<?php
// database/migrations/2024_01_01_000001_create_penduduk_table.php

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
```

## 2. MODELS (app/Models/)

```php
<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username', 'email', 'password', 'role', 'is_active'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function hasRole($role)
    {
        return $this->role === $role;
    }

    public function hasAnyRole($roles)
    {
        return in_array($this->role, $roles);
    }
}
```

```php
<?php
// app/Models/Penduduk.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Penduduk extends Model
{
    use SoftDeletes;

    protected $table = 'penduduk';
    
    protected $fillable = [
        'nik', 'no_kk', 'nama_lengkap', 'gelar_depan', 'gelar_belakang',
        'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'golongan_darah',
        'agama', 'status_perkawinan', 'pekerjaan', 'pendidikan_terakhir',
        'nama_ibu', 'nama_ayah', 'status_hubungan_keluarga', 'kewarganegaraan',
        'no_paspor', 'no_kitas', 'alamat_ktp', 'alamat_domisili', 'rt', 'rw',
        'dusun', 'desa', 'kecamatan', 'kabupaten', 'provinsi', 'kode_pos',
        'no_telepon', 'email', 'status_tinggal', 'cacat_fisik', 'penyakit_kronis',
        'akseptor_kb', 'jenis_kb', 'bpjs_kesehatan', 'no_bpjs',
        'penerima_bansos', 'jenis_bansos', 'created_by', 'updated_by'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function keluarga()
    {
        return $this->belongsToMany(Keluarga::class, 'hubungan_keluarga')
                    ->withPivot('status_hubungan')
                    ->withTimestamps();
    }

    public function keluargaSebagaiKepala()
    {
        return $this->hasOne(Keluarga::class, 'kepala_keluarga_id');
    }

    public function aparatDesa()
    {
        return $this->hasOne(AparatDesa::class);
    }

    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getUmurAttribute()
    {
        if ($this->tanggal_lahir) {
            return $this->tanggal_lahir->age;
        }
        return null;
    }

    public function scopeAktif($query)
    {
        return $query->whereNull('deleted_at');
    }

    public function scopeByDusun($query, $dusun)
    {
        return $query->where('dusun', $dusun);
    }
}
```

## 3. CONTROLLERS (app/Http/Controllers/Admin/)

```php
<?php
// app/Http/Controllers/Admin/DashboardController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\Pengaduan;
use App\Models\Keuangan;
use App\Models\AparatDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik
        $totalPenduduk = Penduduk::count();
        $totalLaki = Penduduk::where('jenis_kelamin', 'L')->count();
        $totalPerempuan = Penduduk::where('jenis_kelamin', 'P')->count();
        $totalKeluarga = Penduduk::distinct('no_kk')->count('no_kk');
        $totalAparat = AparatDesa::where('status', 'Aktif')->count();
        $totalPengaduan = Pengaduan::count();
        $pengaduanPending = Pengaduan::where('status', 'Menunggu')->count();
        
        // Grafik penduduk per dusun
        $pendudukPerDusun = Penduduk::select('dusun', DB::raw('count(*) as total'))
            ->whereNotNull('dusun')
            ->groupBy('dusun')
            ->get();
        
        // Keuangan tahun ini
        $tahunIni = date('Y');
        $pemasukan = Keuangan::whereHas('kategori', function($q) {
            $q->where('tipe', 'Pemasukan');
        })->whereYear('tanggal', $tahunIni)->sum('jumlah');
        
        $pengeluaran = Keuangan::whereHas('kategori', function($q) {
            $q->where('tipe', 'Pengeluaran');
        })->whereYear('tanggal', $tahunIni)->sum('jumlah');
        
        // Pengaduan terbaru
        $pengaduanTerbaru = Pengaduan::with('penduduk', 'kategori')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Grafik usia penduduk
        $usia = [
            '0-5' => Penduduk::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 0 AND 5')->count(),
            '6-12' => Penduduk::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 6 AND 12')->count(),
            '13-17' => Penduduk::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 13 AND 17')->count(),
            '18-25' => Penduduk::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 18 AND 25')->count(),
            '26-35' => Penduduk::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 26 AND 35')->count(),
            '36-50' => Penduduk::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 36 AND 50')->count(),
            '50+' => Penduduk::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) > 50')->count(),
        ];

        return view('admin.dashboard', compact(
            'totalPenduduk',
            'totalLaki',
            'totalPerempuan',
            'totalKeluarga',
            'totalAparat',
            'totalPengaduan',
            'pengaduanPending',
            'pendudukPerDusun',
            'pemasukan',
            'pengeluaran',
            'pengaduanTerbaru',
            'usia'
        ));
    }
}
```

```php
<?php
// app/Http/Controllers/Admin/PendudukController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\Keluarga;
use App\Models\HubunganKeluarga;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use DataTables;
use PDF;

class PendudukController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Penduduk::with(['keluarga', 'createdBy', 'updatedBy'])
                ->select('penduduk.*');
            
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<div class="btn-group" role="group">';
                    $btn .= '<button type="button" class="btn btn-sm btn-info view-btn" data-id="'.$row->id.'"><i class="fas fa-eye"></i></button>';
                    $btn .= '<button type="button" class="btn btn-sm btn-warning edit-btn" data-id="'.$row->id.'"><i class="fas fa-edit"></i></button>';
                    $btn .= '<button type="button" class="btn btn-sm btn-danger delete-btn" data-id="'.$row->id.'"><i class="fas fa-trash"></i></button>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->addColumn('umur', function($row){
                    return $row->umur;
                })
                ->filterColumn('umur', function($query, $keyword) {
                    $query->whereRaw("TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) like ?", ["%{$keyword}%"]);
                })
                ->editColumn('jenis_kelamin', function($row){
                    return $row->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        return view('admin.penduduk.index');
    }

    public function create()
    {
        return view('admin.penduduk.form');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nik' => 'required|unique:penduduk|size:16',
            'nama_lengkap' => 'required|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            $data = $request->all();
            $data['created_by'] = auth()->id();
            
            $penduduk = Penduduk::create($data);

            // Log aktivitas
            LogAktivitas::create([
                'user_id' => auth()->id(),
                'aksi' => 'CREATE',
                'modul' => 'Penduduk',
                'data_id' => $penduduk->id,
                'keterangan' => 'Menambah data penduduk: ' . $penduduk->nama_lengkap,
                'ip_address' => $request->ip()
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data penduduk berhasil disimpan']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        $penduduk = Penduduk::with(['keluarga', 'createdBy', 'updatedBy'])->findOrFail($id);
        return view('admin.penduduk.show', compact('penduduk'));
    }

    public function edit($id)
    {
        $penduduk = Penduduk::findOrFail($id);
        return view('admin.penduduk.form', compact('penduduk'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nik' => 'required|unique:penduduk,nik,'.$id.'|size:16',
            'nama_lengkap' => 'required|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            $penduduk = Penduduk::findOrFail($id);
            $data = $request->all();
            $data['updated_by'] = auth()->id();
            
            $penduduk->update($data);

            LogAktivitas::create([
                'user_id' => auth()->id(),
                'aksi' => 'UPDATE',
                'modul' => 'Penduduk',
                'data_id' => $penduduk->id,
                'keterangan' => 'Mengupdate data penduduk: ' . $penduduk->nama_lengkap,
                'ip_address' => $request->ip()
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data penduduk berhasil diupdate']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $penduduk = Penduduk::findOrFail($id);
            $nama = $penduduk->nama_lengkap;
            
            $penduduk->delete();

            LogAktivitas::create([
                'user_id' => auth()->id(),
                'aksi' => 'DELETE',
                'modul' => 'Penduduk',
                'data_id' => $id,
                'keterangan' => 'Menghapus data penduduk: ' . $nama,
                'ip_address' => request()->ip()
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data penduduk berhasil dihapus']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function exportPdf()
    {
        $penduduk = Penduduk::all();
        $pdf = PDF::loadView('admin.penduduk.pdf', compact('penduduk'));
        return $pdf->download('data-penduduk-'.date('Y-m-d').'.pdf');
    }

    public function import(Request $request)
    {
        // Implementasi import dari Excel
    }
}
```

## 4. MIDDLEWARE (app/Http/Middleware/)

```php
<?php
// app/Http/Middleware/AdminMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->role == 'masyarakat') {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
```

```php
<?php
// app/Http/Middleware/RoleMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!in_array(auth()->user()->role, $roles)) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}
```

## 5. ROUTES (routes/web.php)

```php
<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PendudukController;
use App\Http\Controllers\Admin\AparatDesaController;
use App\Http\Controllers\Admin\KeuanganController;
use App\Http\Controllers\Admin\AsetController;
use App\Http\Controllers\Admin\LahanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PengaduanController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\UserController;

// Route Login
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

// Route Admin dengan middleware
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    // Penduduk
    Route::prefix('penduduk')->name('admin.penduduk.')->group(function () {
        Route::get('/', [PendudukController::class, 'index'])->name('index');
        Route::get('/create', [PendudukController::class, 'create'])->name('create');
        Route::post('/', [PendudukController::class, 'store'])->name('store');
        Route::get('/{id}', [PendudukController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [PendudukController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PendudukController::class, 'update'])->name('update');
        Route::delete('/{id}', [PendudukController::class, 'destroy'])->name('destroy');
        Route::get('/export/pdf', [PendudukController::class, 'exportPdf'])->name('export.pdf');
        Route::post('/import', [PendudukController::class, 'import'])->name('import');
    });
    
    // Aparat Desa
    Route::resource('aparat', AparatDesaController::class)->names('admin.aparat');
    
    // Keuangan
    Route::resource('keuangan', KeuanganController::class)->names('admin.keuangan');
    Route::get('/keuangan/laporan/bulanan', [KeuanganController::class, 'laporanBulanan'])->name('admin.keuangan.laporan.bulanan');
    
    // Aset
    Route::resource('aset', AsetController::class)->names('admin.aset');
    
    // Lahan
    Route::resource('lahan', LahanController::class)->names('admin.lahan');
    
    // Laporan
    Route::prefix('laporan')->name('admin.laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::post('/generate', [LaporanController::class, 'generate'])->name('generate');
        Route::get('/download/{id}', [LaporanController::class, 'download'])->name('download');
    });
    
    // Pengaduan
    Route::resource('pengaduan', PengaduanController::class)->names('admin.pengaduan');
    Route::post('/pengaduan/{id}/tanggapan', [PengaduanController::class, 'tanggapan'])->name('admin.pengaduan.tanggapan');
    
    // Pengaturan
    Route::prefix('pengaturan')->name('admin.pengaturan.')->group(function () {
        Route::get('/profile', [PengaturanController::class, 'profile'])->name('profile');
        Route::put('/profile', [PengaturanController::class, 'updateProfile'])->name('profile.update');
        Route::get('/website', [PengaturanController::class, 'website'])->name('website');
        Route::put('/website', [PengaturanController::class, 'updateWebsite'])->name('website.update');
    });
    
    // Manajemen User
    Route::resource('users', UserController::class)->names('admin.users');
    Route::put('/users/{id}/status', [UserController::class, 'updateStatus'])->name('admin.users.status');
});
```

## 6. VIEWS (resources/views/)
Template saya sudah ada di @dashboard.html jadi tinggal kamu sesuaikan lagi 