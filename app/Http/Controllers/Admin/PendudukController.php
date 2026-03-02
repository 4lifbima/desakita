<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;

class PendudukController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Penduduk::select('penduduk.*');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    return '
                        <div class="flex items-center gap-1.5">
                            <a href="' . route('admin.penduduk.show', $row->id) . '" class="inline-flex items-center px-2.5 py-1.5 bg-blue-50 text-blue-700 border border-blue-200 rounded-lg text-xs font-medium hover:bg-blue-100 transition-colors">
                                <iconify-icon icon="solar:eye-linear" width="14" class="mr-1"></iconify-icon> Detail
                            </a>
                            <a href="' . route('admin.penduduk.edit', $row->id) . '" class="inline-flex items-center px-2.5 py-1.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-lg text-xs font-medium hover:bg-amber-100 transition-colors">
                                <iconify-icon icon="solar:pen-linear" width="14" class="mr-1"></iconify-icon> Edit
                            </a>
                            <button onclick="deletePenduduk(' . $row->id . ')" class="inline-flex items-center px-2.5 py-1.5 bg-red-50 text-red-700 border border-red-200 rounded-lg text-xs font-medium hover:bg-red-100 transition-colors">
                                <iconify-icon icon="solar:trash-bin-trash-linear" width="14" class="mr-1"></iconify-icon> Hapus
                            </button>
                        </div>';
                })
                ->addColumn('umur', function ($row) {
                    return $row->umur ?? '-';
                })
                ->editColumn('jenis_kelamin', function ($row) {
                    $label = $row->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
                    $color = $row->jenis_kelamin === 'L' ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-pink-50 text-pink-700 border-pink-200';
                    return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium border ' . $color . '">' . $label . '</span>';
                })
                ->rawColumns(['action', 'jenis_kelamin'])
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
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $data = $request->all();
            $data['created_by'] = auth()->id();
            $penduduk = Penduduk::create($data);

            LogAktivitas::create([
                'user_id' => auth()->id(),
                'aksi' => 'CREATE',
                'modul' => 'Penduduk',
                'data_id' => $penduduk->id,
                'keterangan' => 'Menambah data penduduk: ' . $penduduk->nama_lengkap,
                'ip_address' => $request->ip(),
                'created_at' => now(),
            ]);

            DB::commit();
            return redirect()->route('admin.penduduk.index')->with('success', 'Data penduduk berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $penduduk = Penduduk::with(['createdBy', 'updatedBy'])->findOrFail($id);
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
            'nik' => 'required|unique:penduduk,nik,' . $id . '|size:16',
            'nama_lengkap' => 'required|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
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
                'ip_address' => $request->ip(),
                'created_at' => now(),
            ]);

            DB::commit();
            return redirect()->route('admin.penduduk.index')->with('success', 'Data penduduk berhasil diupdate.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage())->withInput();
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
                'ip_address' => request()->ip(),
                'created_at' => now(),
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data penduduk berhasil dihapus.']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function exportPdf()
    {
        $penduduk = Penduduk::orderBy('nama_lengkap')->get();
        $pdf = Pdf::loadView('admin.penduduk.pdf', compact('penduduk'));
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('data-penduduk-' . date('Y-m-d') . '.pdf');
    }

    public function import(Request $request)
    {
        // TODO: implementasi import Excel
        return redirect()->back()->with('info', 'Fitur import segera tersedia.');
    }
}
