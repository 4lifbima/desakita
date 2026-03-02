@extends('layouts.admin')
@section('title', isset($aparat) ? 'Edit Aparat' : 'Tambah Aparat')
@section('breadcrumb')
<a href="{{ route('admin.aparat.index') }}" class="hover:text-primary">Aparat Desa</a>
<iconify-icon icon="solar:alt-arrow-right-linear" width="14" class="mx-1.5"></iconify-icon>
<span class="text-primary font-semibold">{{ isset($aparat) ? 'Edit' : 'Tambah' }}</span>
@endsection
@section('content')
<div class="mb-6"><h1 class="text-2xl font-bold text-primary">{{ isset($aparat) ? 'Edit Aparat Desa' : 'Tambah Aparat Desa' }}</h1></div>
<form action="{{ isset($aparat) ? route('admin.aparat.update', $aparat->id) : route('admin.aparat.store') }}" method="POST">
    @csrf @if(isset($aparat)) @method('PUT') @endif
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Penduduk</label>
                <select name="penduduk_id" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    <option value="">-- Pilih Penduduk --</option>
                    @foreach($penduduk as $p)
                    <option value="{{ $p->id }}" {{ old('penduduk_id', $aparat->penduduk_id ?? '') == $p->id ? 'selected' : '' }}>{{ $p->nama_lengkap }} ({{ $p->nik }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jabatan <span class="text-red-500">*</span></label>
                <input type="text" name="jabatan" value="{{ old('jabatan', $aparat->jabatan ?? '') }}" required class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Pangkat</label>
                <input type="text" name="pangkat" value="{{ old('pangkat', $aparat->pangkat ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Golongan</label>
                <input type="text" name="golongan" value="{{ old('golongan', $aparat->golongan ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. SK</label>
                <input type="text" name="nomor_sk" value="{{ old('nomor_sk', $aparat->nomor_sk ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal SK</label>
                <input type="date" name="tanggal_sk" value="{{ old('tanggal_sk', isset($aparat) ? $aparat->tanggal_sk?->format('Y-m-d') : '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Masa Jabatan Mulai</label>
                <input type="date" name="masa_jabatan_mulai" value="{{ old('masa_jabatan_mulai', isset($aparat) ? $aparat->masa_jabatan_mulai?->format('Y-m-d') : '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Masa Jabatan Selesai</label>
                <input type="date" name="masa_jabatan_selesai" value="{{ old('masa_jabatan_selesai', isset($aparat) ? $aparat->masa_jabatan_selesai?->format('Y-m-d') : '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status</label>
                <select name="status" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    @foreach(['Aktif','Nonaktif','Cuti'] as $s)
                    <option {{ old('status', $aparat->status ?? 'Aktif') == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Keterangan</label>
                <textarea name="keterangan" rows="3" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary resize-none">{{ old('keterangan', $aparat->keterangan ?? '') }}</textarea>
            </div>
        </div>
    </div>
    <div class="flex items-center gap-3 mt-5">
        <a href="{{ route('admin.aparat.index') }}" class="px-6 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary/90 shadow-md shadow-primary/25 flex items-center gap-2">
            <iconify-icon icon="solar:diskette-linear" width="16"></iconify-icon>
            {{ isset($aparat) ? 'Update' : 'Simpan' }}
        </button>
    </div>
</form>
@endsection
