<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\KategoriPengaduan;
use App\Models\LogPengaduan;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Pengaduan::with('penduduk', 'kategori');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('pelapor', fn($row) => $row->penduduk?->nama_lengkap ?? 'Anonim')
                ->addColumn('kategori_nama', fn($row) => $row->kategori?->nama_kategori ?? '-')
                ->editColumn('prioritas', function ($row) {
                    $c = ['Rendah' => 'bg-gray-100 text-gray-700', 'Sedang' => 'bg-blue-50 text-blue-700', 'Tinggi' => 'bg-orange-50 text-orange-700', 'Darurat' => 'bg-red-50 text-red-700'];
                    return '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium border ' . ($c[$row->prioritas] ?? '') . '">' . $row->prioritas . '</span>';
                })
                ->editColumn('status', function ($row) {
                    $c = ['Menunggu' => 'bg-yellow-50 text-yellow-700 border-yellow-200', 'Diproses' => 'bg-blue-50 text-blue-700 border-blue-200', 'Selesai' => 'bg-green-50 text-green-700 border-green-200', 'Ditolak' => 'bg-red-50 text-red-700 border-red-200'];
                    return '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium border ' . ($c[$row->status] ?? '') . '">' . $row->status . '</span>';
                })
                ->addColumn('action', function ($row) {
                    return '
                        <a href="' . route('admin.pengaduan.show', $row->id) . '" class="inline-flex items-center px-2.5 py-1.5 bg-blue-50 text-blue-700 border border-blue-200 rounded-lg text-xs font-medium hover:bg-blue-100">Detail</a>
                        <button onclick="deletePengaduan(' . $row->id . ')" class="inline-flex items-center px-2.5 py-1.5 bg-red-50 text-red-700 border border-red-200 rounded-lg text-xs font-medium hover:bg-red-100">Hapus</button>';
                })
                ->rawColumns(['action', 'status', 'prioritas'])
                ->make(true);
        }
        $kategori = KategoriPengaduan::all();
        return view('admin.pengaduan.index', compact('kategori'));
    }

    public function create()
    {
        $kategori = KategoriPengaduan::all();
        return view('admin.pengaduan.form', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate(['judul' => 'required|max:200', 'isi_pengaduan' => 'required', 'kategori_id' => 'required']);
        try {
            $data = $request->all();
            $data['no_tiket'] = 'PGD-' . date('Ymd') . '-' . str_pad(Pengaduan::count() + 1, 4, '0', STR_PAD_LEFT);
            Pengaduan::create($data);
            return redirect()->route('admin.pengaduan.index')->with('success', 'Pengaduan berhasil ditambah.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::with('penduduk', 'kategori', 'logPengaduan.user', 'ditanggapiOleh')->findOrFail($id);
        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    public function edit($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $kategori = KategoriPengaduan::all();
        return view('admin.pengaduan.form', compact('pengaduan', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['judul' => 'required|max:200', 'isi_pengaduan' => 'required']);
        Pengaduan::findOrFail($id)->update($request->all());
        return redirect()->route('admin.pengaduan.index')->with('success', 'Pengaduan berhasil diupdate.');
    }

    public function destroy($id)
    {
        try {
            Pengaduan::findOrFail($id)->delete();
            return response()->json(['success' => true, 'message' => 'Pengaduan berhasil dihapus.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function tanggapan(Request $request, $id)
    {
        $request->validate(['tanggapan' => 'required', 'status' => 'required|in:Menunggu,Diproses,Selesai,Ditolak']);
        DB::beginTransaction();
        try {
            $pengaduan = Pengaduan::findOrFail($id);
            $pengaduan->update([
                'tanggapan' => $request->tanggapan,
                'status' => $request->status,
                'ditanggapi_oleh' => auth()->id(),
                'tanggal_ditanggapi' => now(),
            ]);
            LogPengaduan::create([
                'pengaduan_id' => $id,
                'status' => $request->status,
                'keterangan' => $request->tanggapan,
                'user_id' => auth()->id(),
                'created_at' => now(),
            ]);
            DB::commit();
            return redirect()->back()->with('success', 'Tanggapan berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
