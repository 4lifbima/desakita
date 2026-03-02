<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AparatDesa;
use App\Models\Penduduk;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class AparatDesaController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = AparatDesa::with('penduduk');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('nama', fn($row) => $row->penduduk?->nama_lengkap ?? '-')
                ->addColumn('action', function ($row) {
                    return '
                        <div class="flex items-center gap-1.5">
                            <a href="' . route('admin.aparat.show', $row->id) . '" class="inline-flex items-center px-2.5 py-1.5 bg-blue-50 text-blue-700 border border-blue-200 rounded-lg text-xs font-medium hover:bg-blue-100 transition-colors">
                                <iconify-icon icon="solar:eye-linear" width="14" class="mr-1"></iconify-icon> Detail
                            </a>
                            <a href="' . route('admin.aparat.edit', $row->id) . '" class="inline-flex items-center px-2.5 py-1.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-lg text-xs font-medium hover:bg-amber-100 transition-colors">
                                <iconify-icon icon="solar:pen-linear" width="14" class="mr-1"></iconify-icon> Edit
                            </a>
                            <button onclick="deleteAparat(' . $row->id . ')" class="inline-flex items-center px-2.5 py-1.5 bg-red-50 text-red-700 border border-red-200 rounded-lg text-xs font-medium hover:bg-red-100 transition-colors">
                                <iconify-icon icon="solar:trash-bin-trash-linear" width="14" class="mr-1"></iconify-icon> Hapus
                            </button>
                        </div>';
                })
                ->editColumn('status', function ($row) {
                    $colors = ['Aktif' => 'bg-green-50 text-green-700 border-green-200', 'Nonaktif' => 'bg-gray-100 text-gray-700 border-gray-200', 'Cuti' => 'bg-yellow-50 text-yellow-700 border-yellow-200'];
                    $color = $colors[$row->status] ?? 'bg-gray-100 text-gray-700';
                    return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium border ' . $color . '">' . $row->status . '</span>';
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }

        return view('admin.aparat.index');
    }

    public function create()
    {
        $penduduk = Penduduk::orderBy('nama_lengkap')->get();
        return view('admin.aparat.form', compact('penduduk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jabatan' => 'required|max:100',
        ]);
        DB::beginTransaction();
        try {
            $data = $request->all();
            $data['created_by'] = auth()->id();
            $aparat = AparatDesa::create($data);
            LogAktivitas::create(['user_id' => auth()->id(), 'aksi' => 'CREATE', 'modul' => 'Aparat Desa', 'data_id' => $aparat->id, 'keterangan' => 'Menambah aparat: ' . $aparat->jabatan, 'ip_address' => $request->ip(), 'created_at' => now()]);
            DB::commit();
            return redirect()->route('admin.aparat.index')->with('success', 'Data aparat desa berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $aparat = AparatDesa::with(['penduduk', 'riwayatJabatan'])->findOrFail($id);
        return view('admin.aparat.show', compact('aparat'));
    }

    public function edit($id)
    {
        $aparat = AparatDesa::findOrFail($id);
        $penduduk = Penduduk::orderBy('nama_lengkap')->get();
        return view('admin.aparat.form', compact('aparat', 'penduduk'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['jabatan' => 'required|max:100']);
        DB::beginTransaction();
        try {
            $aparat = AparatDesa::findOrFail($id);
            $aparat->update(array_merge($request->all(), ['updated_by' => auth()->id()]));
            LogAktivitas::create(['user_id' => auth()->id(), 'aksi' => 'UPDATE', 'modul' => 'Aparat Desa', 'data_id' => $id, 'keterangan' => 'Update aparat: ' . $aparat->jabatan, 'ip_address' => $request->ip(), 'created_at' => now()]);
            DB::commit();
            return redirect()->route('admin.aparat.index')->with('success', 'Data aparat desa berhasil diupdate.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            AparatDesa::findOrFail($id)->delete();
            return response()->json(['success' => true, 'message' => 'Data aparat berhasil dihapus.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
