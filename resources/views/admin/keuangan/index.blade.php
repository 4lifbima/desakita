@extends('layouts.admin')
@section('title', 'Keuangan')
@section('breadcrumb')<span class="text-primary font-semibold">Keuangan</span>@endsection
@section('content')
<div class="flex items-center justify-between mb-6">
    <div><h1 class="text-2xl font-bold text-primary">Manajemen Keuangan</h1><p class="text-sm text-gray-400 mt-0.5">APBDes & transaksi keuangan desa</p></div>
    <a href="{{ route('admin.keuangan.create') }}" class="flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-xl text-sm font-semibold shadow-md shadow-primary/25 hover:bg-primary/90 transition-all">
        <iconify-icon icon="solar:add-circle-linear" width="16"></iconify-icon> Tambah Transaksi
    </a>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center gap-4">
        <div class="w-11 h-11 rounded-xl bg-green-50 flex items-center justify-center"><iconify-icon icon="solar:arrow-up-linear" width="22" class="text-green-600"></iconify-icon></div>
        <div><p class="text-xs text-gray-400">Total Pemasukan</p><p class="text-lg font-bold text-gray-800">Rp {{ number_format($summary['pemasukan'], 0, ',', '.') }}</p></div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center gap-4">
        <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center"><iconify-icon icon="solar:arrow-down-linear" width="22" class="text-red-500"></iconify-icon></div>
        <div><p class="text-xs text-gray-400">Total Pengeluaran</p><p class="text-lg font-bold text-gray-800">Rp {{ number_format($summary['pengeluaran'], 0, ',', '.') }}</p></div>
    </div>
    <div class="bg-primary rounded-2xl p-5 flex items-center gap-4">
        <div class="w-11 h-11 rounded-xl bg-white/15 flex items-center justify-center"><iconify-icon icon="solar:wallet-bold" width="22" class="text-white"></iconify-icon></div>
        <div><p class="text-xs text-white/70">Saldo</p><p class="text-lg font-bold text-white">Rp {{ number_format($summary['pemasukan'] - $summary['pengeluaran'], 0, ',', '.') }}</p></div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-5 overflow-x-auto">
        <table id="tableKeuangan" class="w-full" style="width:100%">
            <thead><tr><th>No</th><th>Tanggal</th><th>Kode</th><th>Nama Transaksi</th><th>Kategori</th><th>Tipe</th><th>Jumlah</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<div id="deleteModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6">
        <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4"><iconify-icon icon="solar:trash-bin-trash-bold" width="24" class="text-red-600"></iconify-icon></div>
        <h3 class="text-lg font-bold text-gray-900 text-center mb-2">Hapus Transaksi?</h3>
        <div class="flex gap-3 mt-5">
            <button onclick="closeModal()" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50">Batal</button>
            <button id="confirmDelete" class="flex-1 py-2.5 bg-red-600 text-white rounded-xl text-sm font-semibold hover:bg-red-700">Ya, Hapus</button>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
let deleteId = null;
const table = $('#tableKeuangan').DataTable({
    processing: true, serverSide: true,
    ajax: '{{ route("admin.keuangan.index") }}',
    columns: [
        { data: 'DT_RowIndex', orderable: false, searchable: false, width: '50px' },
        { data: 'tanggal', name: 'tanggal' },
        { data: 'kode_transaksi', name: 'kode_transaksi', className: 'font-mono text-xs' },
        { data: 'nama_transaksi', name: 'nama_transaksi' },
        { data: 'kategori.nama_kategori', name: 'kategori.nama_kategori' },
        { data: 'tipe', name: 'tipe', render: (d) => d === 'Pemasukan' ? '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-200">Pemasukan</span>' : '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-200">Pengeluaran</span>' },
        { data: 'jumlah', name: 'jumlah', className: 'font-semibold' },
        { data: 'status', name: 'status' },
        { data: 'action', orderable: false, searchable: false },
    ],
    language: { search: '', searchPlaceholder: 'Cari transaksi...', lengthMenu: 'Tampilkan _MENU_', zeroRecords: 'Tidak ada data', info: 'Menampilkan _START_-_END_ dari _TOTAL_', paginate: { previous: '‹', next: '›' } }
});
function deleteKeuangan(id) { deleteId = id; document.getElementById('deleteModal').classList.remove('hidden'); }
function closeModal() { document.getElementById('deleteModal').classList.add('hidden'); }
document.getElementById('confirmDelete').addEventListener('click', function() {
    $.ajax({ url: '/admin/keuangan/' + deleteId, type: 'DELETE',
        success: function(res) { if (res.success) { closeModal(); table.ajax.reload(); } }
    });
});
</script>
@endpush
