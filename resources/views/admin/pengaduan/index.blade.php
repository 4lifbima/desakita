@extends('layouts.admin')
@section('title', 'Pengaduan Warga')
@section('breadcrumb')<span class="text-primary font-semibold">Pengaduan</span>@endsection
@section('content')
<div class="flex items-center justify-between mb-6">
    <div><h1 class="text-2xl font-bold text-primary">Pengaduan Masyarakat</h1><p class="text-sm text-gray-400 mt-0.5">Kelola laporan dan aspirasi warga desa</p></div>
    <a href="{{ route('admin.pengaduan.create') }}" class="flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-xl text-sm font-semibold shadow-md shadow-primary/25 hover:bg-primary/90">
        <iconify-icon icon="solar:add-circle-linear" width="16"></iconify-icon> Tambah Pengaduan
    </a>
</div>

{{-- Quick Stats --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-5">
    @foreach([['status'=>'Menunggu','color'=>'bg-yellow-50 border-yellow-200','text'=>'text-yellow-700','icon'=>'solar:clock-linear'],['status'=>'Diproses','color'=>'bg-blue-50 border-blue-200','text'=>'text-blue-700','icon'=>'solar:refresh-linear'],['status'=>'Selesai','color'=>'bg-green-50 border-green-200','text'=>'text-green-700','icon'=>'solar:check-circle-linear'],['status'=>'Ditolak','color'=>'bg-red-50 border-red-200','text'=>'text-red-700','icon'=>'solar:close-circle-linear']] as $s)
    <div class="bg-white rounded-xl border {{ $s['color'] }} shadow-sm p-4 flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg {{ $s['color'] }} flex items-center justify-center"><iconify-icon icon="{{ $s['icon'] }}" width="20" class="{{ $s['text'] }}"></iconify-icon></div>
        <div>
            <p class="text-xs text-gray-500">{{ $s['status'] }}</p>
            <p class="text-lg font-bold {{ $s['text'] }}">{{ \App\Models\Pengaduan::where('status', $s['status'])->count() }}</p>
        </div>
    </div>
    @endforeach
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-5 overflow-x-auto">
        <table id="tablePengaduan" class="w-full" style="width:100%">
            <thead><tr><th>No</th><th>No. Tiket</th><th>Pelapor</th><th>Judul</th><th>Kategori</th><th>Prioritas</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<div id="deleteModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6">
        <h3 class="text-lg font-bold text-gray-900 text-center mb-2">Hapus Pengaduan?</h3>
        <div class="flex gap-3 mt-4"><button onclick="closeModal()" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm font-medium">Batal</button><button id="confirmDelete" class="flex-1 py-2.5 bg-red-600 text-white rounded-xl text-sm font-semibold">Ya, Hapus</button></div>
    </div>
</div>
@endsection
@push('scripts')
<script>
let deleteId = null;
const table = $('#tablePengaduan').DataTable({
    processing: true, serverSide: true,
    ajax: '{{ route("admin.pengaduan.index") }}',
    columns: [
        { data: 'DT_RowIndex', orderable: false, searchable: false, width: '50px' },
        { data: 'no_tiket', name: 'no_tiket', className: 'font-mono text-xs' },
        { data: 'pelapor', orderable: false },
        { data: 'judul', name: 'judul' },
        { data: 'kategori_nama', orderable: false },
        { data: 'prioritas', name: 'prioritas' },
        { data: 'status', name: 'status' },
        { data: 'action', orderable: false, searchable: false },
    ],
    language: { search: '', searchPlaceholder: 'Cari pengaduan...', lengthMenu: 'Tampilkan _MENU_', zeroRecords: 'Tidak ada data', info: 'Menampilkan _START_-_END_ dari _TOTAL_', paginate: { previous: '‹', next: '›' } }
});
function deletePengaduan(id) { deleteId = id; document.getElementById('deleteModal').classList.remove('hidden'); }
function closeModal() { document.getElementById('deleteModal').classList.add('hidden'); }
document.getElementById('confirmDelete').addEventListener('click', function() {
    $.ajax({ url: '/admin/pengaduan/' + deleteId, type: 'DELETE', success: (res) => { if (res.success) { closeModal(); table.ajax.reload(); } } });
});
</script>
@endpush
