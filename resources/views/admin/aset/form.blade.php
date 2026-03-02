@extends('layouts.admin')
@section('title', isset($aset) ? 'Edit Aset' : 'Tambah Aset')
@section('breadcrumb')
<a href="{{ route('admin.aset.index') }}" class="hover:text-primary">Aset Desa</a>
<iconify-icon icon="solar:alt-arrow-right-linear" width="14" class="mx-1.5"></iconify-icon>
<span class="text-primary font-semibold">{{ isset($aset) ? 'Edit' : 'Tambah' }}</span>
@endsection
@section('content')
<div class="mb-6"><h1 class="text-2xl font-bold text-primary">{{ isset($aset) ? 'Edit Aset' : 'Tambah Aset Desa' }}</h1></div>
<form action="{{ isset($aset) ? route('admin.aset.update', $aset->id) : route('admin.aset.store') }}" method="POST">
    @csrf @if(isset($aset)) @method('PUT') @endif
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kode Aset <span class="text-red-500">*</span></label>
                <input type="text" name="kode_aset" value="{{ old('kode_aset', $aset->kode_aset ?? $kodeAset ?? '') }}" required class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary font-mono">
                @error('kode_aset')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Aset <span class="text-red-500">*</span></label>
                <input type="text" name="nama_aset" value="{{ old('nama_aset', $aset->nama_aset ?? '') }}" required class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kategori</label>
                <select name="kategori_id" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    <option value="">Pilih Kategori</option>
                    @foreach($kategori as $k)
                    <option value="{{ $k->id }}" {{ old('kategori_id', $aset->kategori_id ?? '') == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jenis</label>
                <input type="text" name="jenis" value="{{ old('jenis', $aset->jenis ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nilai Perolehan (Rp)</label>
                <input type="number" name="nilai_perolehan" value="{{ old('nilai_perolehan', $aset->nilai_perolehan ?? '') }}" min="0" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Perolehan</label>
                <input type="date" name="tanggal_perolehan" value="{{ old('tanggal_perolehan', isset($aset) ? $aset->tanggal_perolehan?->format('Y-m-d') : '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kondisi</label>
                <select name="kondisi" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    @foreach(['Baik','Rusak Ringan','Rusak Berat'] as $k)
                    <option {{ old('kondisi', $aset->kondisi ?? 'Baik') == $k ? 'selected' : '' }}>{{ $k }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status</label>
                <select name="status" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    @foreach(['Tersedia','Digunakan','Dipinjam','Rusak','Dihapuskan'] as $s)
                    <option {{ old('status', $aset->status ?? 'Tersedia') == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Lokasi</label>
                <input type="text" name="lokasi" value="{{ old('lokasi', $aset->lokasi ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Keterangan</label>
                <textarea name="keterangan" rows="3" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary resize-none">{{ old('keterangan', $aset->keterangan ?? '') }}</textarea>
            </div>
        </div>
    </div>
    <div class="flex items-center gap-3 mt-5">
        <a href="{{ route('admin.aset.index') }}" class="px-6 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary/90 shadow-md shadow-primary/25 flex items-center gap-2">
            <iconify-icon icon="solar:diskette-linear" width="16"></iconify-icon> {{ isset($aset) ? 'Update Aset' : 'Simpan Aset' }}
        </button>
    </div>
</form>
@endsection
