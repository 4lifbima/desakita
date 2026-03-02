<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\Penduduk;
use App\Models\Keuangan;
use App\Models\Aset;
use App\Models\Lahan;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        $laporan = Laporan::with('createdBy')->orderBy('created_at', 'desc')->get();
        return view('admin.laporan.index', compact('laporan'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'jenis_laporan' => 'required',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'required|date|after_or_equal:periode_mulai',
        ]);

        $jenis = $request->jenis_laporan;
        $mulai = $request->periode_mulai;
        $selesai = $request->periode_selesai;

        $data = match ($jenis) {
            'Penduduk' => Penduduk::whereBetween('created_at', [$mulai, $selesai])->get(),
            'Keuangan' => Keuangan::with('kategori')->whereBetween('tanggal', [$mulai, $selesai])->get(),
            'Aset' => Aset::with('kategori')->whereBetween('created_at', [$mulai, $selesai])->get(),
            'Lahan' => Lahan::whereBetween('created_at', [$mulai, $selesai])->get(),
            'Pengaduan' => Pengaduan::with('kategori')->whereBetween('created_at', [$mulai, $selesai])->get(),
            default => collect([]),
        };

        $judul = 'Laporan ' . $jenis . ' ' . date('d/m/Y', strtotime($mulai)) . ' - ' . date('d/m/Y', strtotime($selesai));
        $laporan = Laporan::create([
            'judul' => $judul,
            'jenis_laporan' => $jenis,
            'periode_mulai' => $mulai,
            'periode_selesai' => $selesai,
            'created_by' => auth()->id(),
        ]);

        $pdf = Pdf::loadView('admin.laporan.pdf', compact('laporan', 'data', 'jenis'));
        $fileName = 'laporan-' . strtolower($jenis) . '-' . date('Ymd') . '.pdf';
        $filePath = 'laporan/' . $fileName;
        $pdf->save(storage_path('app/public/' . $filePath));
        $laporan->update(['file_path' => $filePath]);

        return $pdf->download($fileName);
    }

    public function download($id)
    {
        $laporan = Laporan::findOrFail($id);
        if ($laporan->file_path && file_exists(storage_path('app/public/' . $laporan->file_path))) {
            return response()->download(storage_path('app/public/' . $laporan->file_path));
        }
        return redirect()->back()->with('error', 'File laporan tidak ditemukan.');
    }
}
