<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\Pengaduan;
use App\Models\Keuangan;
use App\Models\AparatDesa;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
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
        $pemasukan = Keuangan::whereHas('kategori', function ($q) {
            $q->where('tipe', 'Pemasukan');
        })->whereYear('tanggal', $tahunIni)->sum('jumlah');

        $pengeluaran = Keuangan::whereHas('kategori', function ($q) {
            $q->where('tipe', 'Pengeluaran');
        })->whereYear('tanggal', $tahunIni)->sum('jumlah');

        // Pengaduan terbaru
        $pengaduanTerbaru = Pengaduan::with('penduduk', 'kategori')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Kegiatan akan datang
        $kegiatanAkandatang = Kegiatan::where('tanggal_mulai', '>=', now())
            ->orderBy('tanggal_mulai')
            ->limit(3)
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
            'totalPenduduk', 'totalLaki', 'totalPerempuan', 'totalKeluarga',
            'totalAparat', 'totalPengaduan', 'pengaduanPending',
            'pendudukPerDusun', 'pemasukan', 'pengeluaran',
            'pengaduanTerbaru', 'kegiatanAkandatang', 'usia'
        ));
    }
}
