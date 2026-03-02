@extends('layouts.admin')
@section('title', 'Laporan')
@section('breadcrumb')<span class="text-primary font-semibold">Laporan</span>@endsection
@section('content')
<div class="flex items-center justify-between mb-6">
    <div><h1 class="text-2xl font-bold text-primary">Laporan & Statistik</h1><p class="text-sm text-gray-400 mt-0.5">Generate dan download laporan desa</p></div>
</div>

{{-- Generate Form --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-5">
    <h2 class="text-base font-bold text-gray-800 mb-4">Generate Laporan Baru</h2>
    <form action="{{ route('admin.laporan.generate') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jenis Laporan</label>
            <select name="jenis_laporan" required class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                @foreach(['Penduduk','Keuangan','Aset','Lahan','Pengaduan'] as $j)
                <option>{{ $j }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Periode Mulai</label>
            <input type="date" name="periode_mulai" required class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Periode Selesai</label>
            <input type="date" name="periode_selesai" required class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary/90 shadow-md shadow-primary/25 flex items-center justify-center gap-2">
                <iconify-icon icon="solar:file-download-linear" width="16"></iconify-icon> Generate & Download
            </button>
        </div>
    </form>
</div>

{{-- History --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-5 border-b border-gray-100">
        <h2 class="text-base font-bold text-gray-800">Riwayat Laporan</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50/70 border-b border-gray-100 text-xs uppercase tracking-wider text-gray-400 font-semibold">
                <tr><th class="px-5 py-3.5">Judul</th><th class="px-5 py-3.5">Jenis</th><th class="px-5 py-3.5">Periode</th><th class="px-5 py-3.5">Dibuat Oleh</th><th class="px-5 py-3.5">Tanggal</th><th class="px-5 py-3.5 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-sm">
                @forelse($laporan as $l)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-5 py-4 font-medium text-gray-800">{{ $l->judul }}</td>
                    <td class="px-5 py-4"><span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">{{ $l->jenis_laporan }}</span></td>
                    <td class="px-5 py-4 text-gray-500 text-xs">{{ $l->periode_mulai?->format('d/m/Y') }} – {{ $l->periode_selesai?->format('d/m/Y') }}</td>
                    <td class="px-5 py-4 text-gray-600">{{ $l->createdBy?->name ?? $l->createdBy?->username ?? '-' }}</td>
                    <td class="px-5 py-4 text-gray-500 text-xs">{{ $l->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-5 py-4 text-right">
                        @if($l->file_path)
                        <a href="{{ route('admin.laporan.download', $l->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary/8 text-primary border border-primary/20 rounded-lg text-xs font-medium hover:bg-primary/15 transition-colors">
                            <iconify-icon icon="solar:file-download-linear" width="14"></iconify-icon> Unduh
                        </a>
                        @else
                        <span class="text-xs text-gray-400">File tidak tersedia</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-10 text-center text-gray-400">Belum ada laporan yang digenerate</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
