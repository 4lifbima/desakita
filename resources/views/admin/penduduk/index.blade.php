@extends('layouts.admin')
@section('title', 'Data Penduduk')
@section('breadcrumb')<span class="text-primary font-semibold">Penduduk</span>@endsection

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-primary">Manajemen Penduduk</h1>
        <p class="text-sm text-gray-400 mt-0.5">Data seluruh penduduk desa</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.penduduk.export.pdf') }}" class="flex items-center gap-2 px-4 py-2 bg-red-50 text-red-700 border border-red-200 rounded-xl text-sm font-medium hover:bg-red-100 transition-colors">
            <iconify-icon icon="solar:file-download-linear" width="16"></iconify-icon> Export PDF
        </a>
        <a href="{{ route('admin.penduduk.create') }}" class="flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-xl text-sm font-semibold shadow-md shadow-primary/25 hover:bg-primary/90 transition-all">
            <iconify-icon icon="solar:add-circle-linear" width="16"></iconify-icon> Tambah Penduduk
        </a>
    </div>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex flex-wrap items-center gap-4">
        <div class="flex items-center gap-2 flex-wrap text-sm text-gray-500">
            <span>Filter:</span>
            <select id="filterJK" class="px-3 py-1.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-primary">
                <option value="">Semua JK</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>
            <select id="filterAgama" class="px-3 py-1.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-primary">
                <option value="">Semua Agama</option>
                @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $a)
                <option>{{ $a }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="p-5 overflow-x-auto">
        <table id="tablePenduduk" class="w-full" style="width:100%">
            <thead>
                <tr>
                    <th>No</th><th>Nama Lengkap</th><th>NIK</th><th>JK</th><th>Umur</th><th>Agama</th><th>RT/RW</th><th>Status Kawin</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div id="deleteModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6">
        <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
            <iconify-icon icon="solar:trash-bin-trash-bold" width="24" class="text-red-600"></iconify-icon>
        </div>
        <h3 class="text-lg font-bold text-gray-900 text-center mb-2">Hapus Data?</h3>
        <p class="text-sm text-gray-500 text-center mb-6">Data penduduk yang dihapus tidak dapat dikembalikan.</p>
        <div class="flex gap-3">
            <button onclick="closeDeleteModal()" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50">Batal</button>
            <button id="confirmDelete" class="flex-1 py-2.5 bg-red-600 text-white rounded-xl text-sm font-semibold hover:bg-red-700">Ya, Hapus</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let deleteId = null;
const table = $('#tablePenduduk').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
        url: '{{ route("admin.penduduk.index") }}',
        data: function(d) {
            d.jk = $('#filterJK').val();
            d.agama = $('#filterAgama').val();
        }
    },
    columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, width: '50px' },
        { data: 'nama_lengkap', name: 'nama_lengkap' },
        { data: 'nik', name: 'nik', className: 'font-mono text-xs' },
        { data: 'jenis_kelamin', name: 'jenis_kelamin' },
        { data: 'umur', name: 'umur', orderable: false },
        { data: 'agama', name: 'agama' },
        { data: 'rt', name: 'rt', render: function(d, t, row) { return (row.rt && row.rw) ? row.rt+'/'+row.rw : '-'; } },
        { data: 'status_perkawinan', name: 'status_perkawinan' },
        { data: 'action', name: 'action', orderable: false, searchable: false },
    ],
    pageLength: 15,
    language: { search: '', searchPlaceholder: 'Cari penduduk...', lengthMenu: 'Tampilkan _MENU_ data', zeroRecords: 'Data tidak ditemukan', info: 'Menampilkan _START_-_END_ dari _TOTAL_ data', infoEmpty: 'Tidak ada data', paginate: { previous: '‹', next: '›' } }
});
$('#filterJK, #filterAgama').on('change', function() { table.draw(); });

function deletePenduduk(id) { deleteId = id; document.getElementById('deleteModal').classList.remove('hidden'); }
function closeDeleteModal() { document.getElementById('deleteModal').classList.add('hidden'); deleteId = null; }
document.getElementById('confirmDelete').addEventListener('click', function() {
    if (!deleteId) return;
    $.ajax({ url: '/admin/penduduk/' + deleteId, type: 'DELETE',
        success: function(res) { if (res.success) { closeDeleteModal(); table.ajax.reload(); showToast(res.message, 'success'); } },
        error: function(err) { showToast('Terjadi kesalahan!', 'error'); }
    });
});
function showToast(msg, type) {
    const t = document.createElement('div');
    t.className = 'fixed top-4 right-4 z-[9999] px-4 py-3 rounded-xl shadow-lg border text-sm font-medium ' + (type === 'success' ? 'bg-green-50 text-green-800 border-green-200' : 'bg-red-50 text-red-800 border-red-200');
    t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 4000);
}
</script>
@endpush
