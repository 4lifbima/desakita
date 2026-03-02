<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lahan;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class LahanController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Lahan::query();
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('luas', fn($row) => $row->luas . ' ' . $row->satuan_luas)
                ->editColumn('nilai_perolehan', fn($row) => 'Rp ' . number_format($row->nilai_perolehan, 0, ',', '.'))
                ->editColumn('status_kepemilikan', function ($row) {
                    $c = ['Milik Desa' => 'bg-green-50 text-green-700 border-green-200', 'Milik Negara' => 'bg-blue-50 text-blue-700 border-blue-200', 'Milik Adat' => 'bg-yellow-50 text-yellow-700 border-yellow-200', 'Sengketa' => 'bg-red-50 text-red-700 border-red-200'];
                    return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium border ' . ($c[$row->status_kepemilikan] ?? 'bg-gray-100 text-gray-600') . '">' . $row->status_kepemilikan . '</span>';
                })
                ->addColumn('action', function ($row) {
                    return '
                        <div class="flex items-center gap-1.5">
                            <a href="' . route('admin.lahan.edit', $row->id) . '" class="inline-flex items-center px-2.5 py-1.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-lg text-xs font-medium hover:bg-amber-100">Edit</a>
                            <button onclick="deleteLahan(' . $row->id . ')" class="inline-flex items-center px-2.5 py-1.5 bg-red-50 text-red-700 border border-red-200 rounded-lg text-xs font-medium hover:bg-red-100">Hapus</button>
                        </div>';
                })
                ->rawColumns(['action', 'status_kepemilikan'])
                ->make(true);
        }
        return view('admin.lahan.index');
    }

    public function create()
    {
        $kodeLahan = 'LHN-' . date('Y') . '-' . str_pad(Lahan::count() + 1, 4, '0', STR_PAD_LEFT);
        return view('admin.lahan.form', compact('kodeLahan'));
    }

    public function store(Request $request)
    {
        $request->validate(['kode_lahan' => 'required|unique:lahan', 'jenis_lahan' => 'required']);
        DB::beginTransaction();
        try {
            $lahan = Lahan::create(array_merge($request->all(), ['created_by' => auth()->id()]));
            LogAktivitas::create(['user_id' => auth()->id(), 'aksi' => 'CREATE', 'modul' => 'Lahan', 'data_id' => $lahan->id, 'keterangan' => 'Menambah lahan: ' . $lahan->nama_lahan, 'ip_address' => $request->ip(), 'created_at' => now()]);
            DB::commit();
            return redirect()->route('admin.lahan.index')->with('success', 'Data lahan berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $lahan = Lahan::findOrFail($id);
        return view('admin.lahan.show', compact('lahan'));
    }

    public function edit($id)
    {
        $lahan = Lahan::findOrFail($id);
        return view('admin.lahan.form', compact('lahan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['kode_lahan' => 'required|unique:lahan,kode_lahan,' . $id]);
        DB::beginTransaction();
        try {
            $lahan = Lahan::findOrFail($id);
            $lahan->update(array_merge($request->all(), ['updated_by' => auth()->id()]));
            DB::commit();
            return redirect()->route('admin.lahan.index')->with('success', 'Data lahan berhasil diupdate.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            Lahan::findOrFail($id)->delete();
            return response()->json(['success' => true, 'message' => 'Data lahan berhasil dihapus.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
