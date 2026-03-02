@extends('layouts.admin')
@section('title', 'Aset Desa')
@section('breadcrumb')<span class="text-primary font-semibold">Aset Desa</span>@endsection
@section('content')
<div class="flex items-center justify-between mb-6">
    <div><h1 class="text-2xl font-bold text-primary">Inventaris Aset Desa</h1><p class="text-sm text-gray-400 mt-0.5">Manajemen aset dan barang milik desa</p></div>
    <a href="{{ route('admin.aset.create') }}" class="flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-xl text-sm font-semibold shadow-md shadow-primary/25 hover:bg-primary/90">
        <iconify-icon icon="solar:add-circle-linear" width="16"></iconify-icon> Tambah Aset
    </a>
</div>
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-5 overflow-x-auto">
        <table id="tableAset" class="w-full" style="width:100%">
            <thead><tr><th>No</th><th>Kode</th><th>Nama Aset</th><th>Jenis</th><th>Kondisi</th><th>Nilai Perolehan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
</div>
<div id="deleteModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6">
        <h3 class="text-lg font-bold text-gray-900 text-center mb-2">Hapus Aset?</h3>
        <div class="flex gap-3 mt-4"><button onclick="closeModal()" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm font-medium">Batal</button><button id="confirmDelete" class="flex-1 py-2.5 bg-red-600 text-white rounded-xl text-sm font-semibold">Ya, Hapus</button></div>
    </div>
</div>
@endsection
@push('scripts')
<script>
let deleteId = null;
const table = $('#tableAset').DataTable({
    processing: true, serverSide: true,
    ajax: '{{ route("admin.aset.index") }}',
    columns: [
        { data: 'DT_RowIndex', orderable: false, searchable: false, width: '50px' },
        { data: 'kode_aset', name: 'kode_aset', className: 'font-mono text-xs' },
        { data: 'nama_aset', name: 'nama_aset' },
        { data: 'jenis', name: 'jenis' },
        { data: 'kondisi', name: 'kondisi' },
        { data: 'nilai_perolehan', name: 'nilai_perolehan' },
        { data: 'status', name: 'status' },
        { data: 'action', orderable: false, searchable: false },
    ],
    language: { search: '', searchPlaceholder: 'Cari aset...', lengthMenu: 'Tampilkan _MENU_', zeroRecords: 'Data tidak ditemukan', info: 'Menampilkan _START_-_END_ dari _TOTAL_', paginate: { previous: '‹', next: '›' } }
});
function deleteAset(id) { deleteId = id; document.getElementById('deleteModal').classList.remove('hidden'); }
function closeModal() { document.getElementById('deleteModal').classList.add('hidden'); }
document.getElementById('confirmDelete').addEventListener('click', function() {
    $.ajax({ url: '/admin/aset/' + deleteId, type: 'DELETE', success: (res) => { if (res.success) { closeModal(); table.ajax.reload(); } } });
});
</script>
@endpush
