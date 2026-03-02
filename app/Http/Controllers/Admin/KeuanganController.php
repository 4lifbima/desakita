<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keuangan;
use App\Models\KategoriKeuangan;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class KeuanganController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Keuangan::with('kategori');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('tipe', fn($row) => $row->kategori?->tipe ?? '-')
                ->editColumn('jumlah', fn($row) => 'Rp ' . number_format($row->jumlah, 0, ',', '.'))
                ->editColumn('tanggal', fn($row) => $row->tanggal?->format('d/m/Y'))
                ->editColumn('status', function ($row) {
                    $colors = ['Draft' => 'bg-gray-100 text-gray-600', 'Disetujui' => 'bg-green-50 text-green-700 border-green-200', 'Ditolak' => 'bg-red-50 text-red-700 border-red-200'];
                    $c = $colors[$row->status] ?? 'bg-gray-100 text-gray-600';
                    return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium border ' . $c . '">' . $row->status . '</span>';
                })
                ->addColumn('action', function ($row) {
                    return '
                        <div class="flex items-center gap-1.5">
                            <a href="' . route('admin.keuangan.show', $row->id) . '" class="inline-flex items-center px-2.5 py-1.5 bg-blue-50 text-blue-700 border border-blue-200 rounded-lg text-xs font-medium hover:bg-blue-100 transition-colors">Detail</a>
                            <a href="' . route('admin.keuangan.edit', $row->id) . '" class="inline-flex items-center px-2.5 py-1.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-lg text-xs font-medium hover:bg-amber-100 transition-colors">Edit</a>
                            <button onclick="deleteKeuangan(' . $row->id . ')" class="inline-flex items-center px-2.5 py-1.5 bg-red-50 text-red-700 border border-red-200 rounded-lg text-xs font-medium hover:bg-red-100 transition-colors">Hapus</button>
                        </div>';
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }
        $summary = [
            'pemasukan' => Keuangan::whereHas('kategori', fn($q) => $q->where('tipe', 'Pemasukan'))->whereYear('tanggal', date('Y'))->sum('jumlah'),
            'pengeluaran' => Keuangan::whereHas('kategori', fn($q) => $q->where('tipe', 'Pengeluaran'))->whereYear('tanggal', date('Y'))->sum('jumlah'),
        ];
        return view('admin.keuangan.index', compact('summary'));
    }

    public function create()
    {
        $kategori = KategoriKeuangan::all();
        $kodeTransaksi = 'TRX-' . date('Ym') . '-' . str_pad(Keuangan::count() + 1, 4, '0', STR_PAD_LEFT);
        return view('admin.keuangan.form', compact('kategori', 'kodeTransaksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_transaksi' => 'required|max:200',
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric|min:0',
            'kategori_id' => 'required|exists:kategori_keuangan,id',
        ]);
        DB::beginTransaction();
        try {
            $data = $request->all();
            $data['created_by'] = auth()->id();
            $keuangan = Keuangan::create($data);
            LogAktivitas::create(['user_id' => auth()->id(), 'aksi' => 'CREATE', 'modul' => 'Keuangan', 'data_id' => $keuangan->id, 'keterangan' => 'Menambah transaksi: ' . $keuangan->nama_transaksi, 'ip_address' => $request->ip(), 'created_at' => now()]);
            DB::commit();
            return redirect()->route('admin.keuangan.index')->with('success', 'Transaksi berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $keuangan = Keuangan::with('kategori', 'createdBy', 'disetujuiOleh')->findOrFail($id);
        return view('admin.keuangan.show', compact('keuangan'));
    }

    public function edit($id)
    {
        $keuangan = Keuangan::findOrFail($id);
        $kategori = KategoriKeuangan::all();
        return view('admin.keuangan.form', compact('keuangan', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama_transaksi' => 'required|max:200', 'tanggal' => 'required|date', 'jumlah' => 'required|numeric|min:0']);
        DB::beginTransaction();
        try {
            $keuangan = Keuangan::findOrFail($id);
            $keuangan->update(array_merge($request->all(), ['updated_by' => auth()->id()]));
            DB::commit();
            return redirect()->route('admin.keuangan.index')->with('success', 'Transaksi berhasil diupdate.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            Keuangan::findOrFail($id)->delete();
            return response()->json(['success' => true, 'message' => 'Transaksi berhasil dihapus.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function laporanBulanan()
    {
        $data = Keuangan::with('kategori')
            ->selectRaw('YEAR(tanggal) as tahun, MONTH(tanggal) as bulan, SUM(jumlah) as total')
            ->groupByRaw('YEAR(tanggal), MONTH(tanggal)')
            ->orderByRaw('YEAR(tanggal), MONTH(tanggal)')
            ->get();
        return view('admin.keuangan.laporan', compact('data'));
    }
}
