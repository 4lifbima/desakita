<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class AsetController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Aset::with('kategori');
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('nilai_perolehan', fn($row) => 'Rp ' . number_format($row->nilai_perolehan, 0, ',', '.'))
                ->editColumn('kondisi', function ($row) {
                    $c = ['Baik' => 'bg-green-50 text-green-700 border-green-200', 'Rusak Ringan' => 'bg-yellow-50 text-yellow-700 border-yellow-200', 'Rusak Berat' => 'bg-red-50 text-red-700 border-red-200'];
                    return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium border ' . ($c[$row->kondisi] ?? 'bg-gray-100 text-gray-600') . '">' . $row->kondisi . '</span>';
                })
                ->editColumn('status', function ($row) {
                    $c = ['Tersedia' => 'bg-green-50 text-green-700 border-green-200', 'Digunakan' => 'bg-blue-50 text-blue-700 border-blue-200', 'Dipinjam' => 'bg-orange-50 text-orange-700 border-orange-200', 'Rusak' => 'bg-red-50 text-red-700 border-red-200', 'Dihapuskan' => 'bg-gray-100 text-gray-500 border-gray-200'];
                    return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium border ' . ($c[$row->status] ?? 'bg-gray-100 text-gray-600') . '">' . $row->status . '</span>';
                })
                ->addColumn('action', function ($row) {
                    return '
                        <div class="flex items-center gap-1.5">
                            <a href="' . route('admin.aset.edit', $row->id) . '" class="inline-flex items-center px-2.5 py-1.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-lg text-xs font-medium hover:bg-amber-100">Edit</a>
                            <button onclick="deleteAset(' . $row->id . ')" class="inline-flex items-center px-2.5 py-1.5 bg-red-50 text-red-700 border border-red-200 rounded-lg text-xs font-medium hover:bg-red-100">Hapus</button>
                        </div>';
                })
                ->rawColumns(['action', 'kondisi', 'status'])
                ->make(true);
        }
        return view('admin.aset.index');
    }

    public function create()
    {
        $kategori = KategoriAset::all();
        $kodeAset = 'AST-' . date('Y') . '-' . str_pad(Aset::count() + 1, 4, '0', STR_PAD_LEFT);
        return view('admin.aset.form', compact('kategori', 'kodeAset'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama_aset' => 'required|max:200', 'kode_aset' => 'required|unique:aset']);
        DB::beginTransaction();
        try {
            $aset = Aset::create(array_merge($request->all(), ['created_by' => auth()->id()]));
            LogAktivitas::create(['user_id' => auth()->id(), 'aksi' => 'CREATE', 'modul' => 'Aset', 'data_id' => $aset->id, 'keterangan' => 'Menambah aset: ' . $aset->nama_aset, 'ip_address' => $request->ip(), 'created_at' => now()]);
            DB::commit();
            return redirect()->route('admin.aset.index')->with('success', 'Aset berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $aset = Aset::with('kategori', 'penggunaan')->findOrFail($id);
        return view('admin.aset.show', compact('aset'));
    }

    public function edit($id)
    {
        $aset = Aset::findOrFail($id);
        $kategori = KategoriAset::all();
        return view('admin.aset.form', compact('aset', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama_aset' => 'required|max:200', 'kode_aset' => 'required|unique:aset,kode_aset,' . $id]);
        DB::beginTransaction();
        try {
            $aset = Aset::findOrFail($id);
            $aset->update(array_merge($request->all(), ['updated_by' => auth()->id()]));
            DB::commit();
            return redirect()->route('admin.aset.index')->with('success', 'Aset berhasil diupdate.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            Aset::findOrFail($id)->delete();
            return response()->json(['success' => true, 'message' => 'Aset berhasil dihapus.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
