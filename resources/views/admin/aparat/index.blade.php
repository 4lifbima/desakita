@extends('layouts.admin')
@section('title', 'Aparat Desa')
@section('breadcrumb')<span class="text-primary font-semibold">Aparat Desa</span>@endsection
@section('content')
<div class="flex items-center justify-between mb-6">
    <div><h1 class="text-2xl font-bold text-primary">Aparat Desa</h1><p class="text-sm text-gray-400 mt-0.5">Data perangkat dan pegawai desa</p></div>
    <a href="{{ route('admin.aparat.create') }}" class="flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-xl text-sm font-semibold shadow-md shadow-primary/25 hover:bg-primary/90 transition-all">
        <iconify-icon icon="solar:add-circle-linear" width="16"></iconify-icon> Tambah Aparat
    </a>
</div>
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-5 overflow-x-auto">
        <table id="tableAparat" class="w-full" style="width:100%">
            <thead><tr><th>No</th><th>Nama</th><th>Jabatan</th><th>Pangkat/Gol</th><th>Masa Jabatan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
</div>
<div id="deleteModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6">
        <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4"><iconify-icon icon="solar:trash-bin-trash-bold" width="24" class="text-red-600"></iconify-icon></div>
        <h3 class="text-lg font-bold text-gray-900 text-center mb-2">Hapus Data Aparat?</h3>
        <p class="text-sm text-gray-500 text-center mb-5">Data yang dihapus tidak dapat dikembalikan.</p>
        <div class="flex gap-3">
            <button onclick="closeModal()" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50">Batal</button>
            <button id="confirmDelete" class="flex-1 py-2.5 bg-red-600 text-white rounded-xl text-sm font-semibold hover:bg-red-700">Ya, Hapus</button>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
let deleteId = null;
const table = $('#tableAparat').DataTable({
    processing: true, serverSide: true,
    ajax: '{{ route("admin.aparat.index") }}',
    columns: [
        { data: 'DT_RowIndex', orderable: false, searchable: false, width: '50px' },
        { data: 'nama', name: 'penduduk.nama_lengkap' },
        { data: 'jabatan', name: 'jabatan' },
        { data: 'pangkat', name: 'pangkat', render: (d, t, row) => (row.pangkat ? row.pangkat : '-') + (row.golongan ? ' / ' + row.golongan : '') },
        { data: 'masa_jabatan_mulai', name: 'masa_jabatan_mulai', render: (d, t, row) => (row.masa_jabatan_mulai || '-') },
        { data: 'status', name: 'status' },
        { data: 'action', orderable: false, searchable: false },
    ],
    language: { search: '', searchPlaceholder: 'Cari...', lengthMenu: 'Tampilkan _MENU_', zeroRecords: 'Tidak ada data', info: 'Menampilkan _START_-_END_ dari _TOTAL_', paginate: { previous: '‹', next: '›' } }
});
function deleteAparat(id) { deleteId = id; document.getElementById('deleteModal').classList.remove('hidden'); }
function closeModal() { document.getElementById('deleteModal').classList.add('hidden'); }
document.getElementById('confirmDelete').addEventListener('click', function() {
    $.ajax({ url: '/admin/aparat/' + deleteId, type: 'DELETE',
        success: function(res) { if (res.success) { closeModal(); table.ajax.reload(); } }
    });
});
</script>
@endpush
