<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\KategoriKeuangan;
use App\Models\KategoriAset;
use App\Models\KategoriPengaduan;
use App\Models\Setting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Users ───────────────────────────────────────────────────────────
        $users = [
            ['username' => 'superadmin', 'name' => 'Super Administrator', 'email' => 'superadmin@desakita.id', 'role' => 'super_admin'],
            ['username' => 'admin',      'name' => 'Admin Desa',          'email' => 'admin@desakita.id',      'role' => 'admin_desa'],
            ['username' => 'kades',      'name' => 'Kepala Desa',         'email' => 'kades@desakita.id',      'role' => 'kepala_desa'],
            ['username' => 'staff',      'name' => 'Staff Desa',          'email' => 'staff@desakita.id',      'role' => 'staff'],
        ];
        foreach ($users as $u) {
            User::firstOrCreate(['email' => $u['email']], array_merge($u, [
                'password' => Hash::make('password123'),
                'is_active' => true,
            ]));
        }

        // ─── Kategori Keuangan ────────────────────────────────────────────────
        $kategoriKeuangan = [
            ['nama_kategori' => 'Dana Desa', 'tipe' => 'Pemasukan', 'deskripsi' => 'Dana transfer dari pemerintah pusat'],
            ['nama_kategori' => 'Pajak Bumi dan Bangunan', 'tipe' => 'Pemasukan', 'deskripsi' => 'Pendapatan dari PBB'],
            ['nama_kategori' => 'Retribusi Desa', 'tipe' => 'Pemasukan', 'deskripsi' => 'Pendapatan retribusi'],
            ['nama_kategori' => 'Belanja Pegawai', 'tipe' => 'Pengeluaran', 'deskripsi' => 'Gaji dan tunjangan aparat'],
            ['nama_kategori' => 'Belanja Barang & Jasa', 'tipe' => 'Pengeluaran', 'deskripsi' => 'Pengadaan barang dan jasa'],
            ['nama_kategori' => 'Belanja Modal', 'tipe' => 'Pengeluaran', 'deskripsi' => 'Investasi aset tetap'],
            ['nama_kategori' => 'Belanja Sosial', 'tipe' => 'Pengeluaran', 'deskripsi' => 'Bantuan sosial kemasyarakatan'],
            ['nama_kategori' => 'Operasional Kantor', 'tipe' => 'Pengeluaran', 'deskripsi' => 'Biaya operasional kantor desa'],
        ];
        foreach ($kategoriKeuangan as $k) {
            KategoriKeuangan::firstOrCreate(['nama_kategori' => $k['nama_kategori']], $k);
        }

        // ─── Kategori Aset ────────────────────────────────────────────────────
        $kategoriAset = [
            ['nama_kategori' => 'Tanah'],
            ['nama_kategori' => 'Gedung dan Bangunan'],
            ['nama_kategori' => 'Peralatan dan Mesin'],
            ['nama_kategori' => 'Jalan, Irigasi, dan Jaringan'],
            ['nama_kategori' => 'Aset Tetap Lainnya'],
            ['nama_kategori' => 'Konstruksi dalam Pengerjaan'],
        ];
        foreach ($kategoriAset as $k) {
            KategoriAset::firstOrCreate(['nama_kategori' => $k['nama_kategori']], $k);
        }

        // ─── Kategori Pengaduan ────────────────────────────────────────────────
        $kategoriPengaduan = [
            ['nama_kategori' => 'Infrastruktur', 'deskripsi' => 'Pengaduan terkait jalan, jembatan, dll'],
            ['nama_kategori' => 'Pelayanan Publik', 'deskripsi' => 'Pengaduan terkait layanan pemerintah'],
            ['nama_kategori' => 'Keamanan', 'deskripsi' => 'Pengaduan terkait keamanan lingkungan'],
            ['nama_kategori' => 'Lingkungan Hidup', 'deskripsi' => 'Pengaduan terkait lingkungan'],
            ['nama_kategori' => 'Sosial', 'deskripsi' => 'Pengaduan permasalahan sosial kemasyarakatan'],
            ['nama_kategori' => 'Lainnya', 'deskripsi' => 'Pengaduan umum lainnya'],
        ];
        foreach ($kategoriPengaduan as $k) {
            KategoriPengaduan::firstOrCreate(['nama_kategori' => $k['nama_kategori']], $k);
        }

        // ─── Settings ─────────────────────────────────────────────────────────
        $settings = [
            ['key' => 'nama_desa', 'value' => 'Desa Contoh Makmur', 'tipe' => 'text', 'kategori' => 'profil'],
            ['key' => 'kecamatan', 'value' => 'Kecamatan Sejahtera', 'tipe' => 'text', 'kategori' => 'profil'],
            ['key' => 'kabupaten', 'value' => 'Kabupaten Makmur', 'tipe' => 'text', 'kategori' => 'profil'],
            ['key' => 'provinsi', 'value' => 'Jawa Tengah', 'tipe' => 'text', 'kategori' => 'profil'],
            ['key' => 'kode_pos', 'value' => '12345', 'tipe' => 'text', 'kategori' => 'profil'],
            ['key' => 'alamat_kantor', 'value' => 'Jl. Desa No. 1, RT 01 RW 01', 'tipe' => 'text', 'kategori' => 'profil'],
            ['key' => 'telepon', 'value' => '0812-3456-7890', 'tipe' => 'text', 'kategori' => 'kontak'],
            ['key' => 'email', 'value' => 'info@desa.go.id', 'tipe' => 'text', 'kategori' => 'kontak'],
            ['key' => 'website', 'value' => 'www.desa.go.id', 'tipe' => 'text', 'kategori' => 'kontak'],
            ['key' => 'nama_kepala_desa', 'value' => 'Bapak Kepala Desa', 'tipe' => 'text', 'kategori' => 'profil'],
        ];
        foreach ($settings as $s) {
            Setting::firstOrCreate(['key' => $s['key']], $s);
        }
    }
}
