@extends('layouts.admin')
@section('title', isset($pengaduan) ? 'Edit Pengaduan' : 'Tambah Pengaduan')
@section('breadcrumb')
<a href="{{ route('admin.pengaduan.index') }}" class="hover:text-primary">Pengaduan</a>
<iconify-icon icon="solar:alt-arrow-right-linear" width="14" class="mx-1.5"></iconify-icon>
<span class="text-primary font-semibold">{{ isset($pengaduan) ? 'Edit' : 'Tambah' }}</span>
@endsection
@section('content')
<div class="mb-6"><h1 class="text-2xl font-bold text-primary">{{ isset($pengaduan) ? 'Edit Pengaduan' : 'Tambah Pengaduan Baru' }}</h1></div>
<form action="{{ isset($pengaduan) ? route('admin.pengaduan.update', $pengaduan->id) : route('admin.pengaduan.store') }}" method="POST">
    @csrf @if(isset($pengaduan)) @method('PUT') @endif
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Judul Pengaduan <span class="text-red-500">*</span></label>
                <input type="text" name="judul" value="{{ old('judul', $pengaduan->judul ?? '') }}" required class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                <select name="kategori_id" required class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    <option value="">Pilih Kategori</option>
                    @foreach($kategori as $k)
                    <option value="{{ $k->id }}" {{ old('kategori_id', $pengaduan->kategori_id ?? '') == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Prioritas</label>
                <select name="prioritas" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    @foreach(['Rendah','Sedang','Tinggi','Darurat'] as $p)
                    <option {{ old('prioritas', $pengaduan->prioritas ?? 'Sedang') == $p ? 'selected' : '' }}>{{ $p }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Isi Pengaduan <span class="text-red-500">*</span></label>
                <textarea name="isi_pengaduan" required rows="6" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary resize-none">{{ old('isi_pengaduan', $pengaduan->isi_pengaduan ?? '') }}</textarea>
            </div>
        </div>
    </div>
    <div class="flex items-center gap-3 mt-5">
        <a href="{{ route('admin.pengaduan.index') }}" class="px-6 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary/90 shadow-md shadow-primary/25 flex items-center gap-2">
            <iconify-icon icon="solar:diskette-linear" width="16"></iconify-icon> {{ isset($pengaduan) ? 'Update' : 'Kirim Pengaduan' }}
        </button>
    </div>
</form>
@endsection
