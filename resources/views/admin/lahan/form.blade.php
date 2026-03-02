@extends('layouts.admin')
@section('title', isset($lahan) ? 'Edit Lahan' : 'Tambah Lahan')
@section('breadcrumb')
<a href="{{ route('admin.lahan.index') }}" class="hover:text-primary">Lahan</a>
<iconify-icon icon="solar:alt-arrow-right-linear" width="14" class="mx-1.5"></iconify-icon>
<span class="text-primary font-semibold">{{ isset($lahan) ? 'Edit' : 'Tambah' }}</span>
@endsection
@section('content')
<div class="mb-6"><h1 class="text-2xl font-bold text-primary">{{ isset($lahan) ? 'Edit Data Lahan' : 'Tambah Data Lahan' }}</h1></div>
<form action="{{ isset($lahan) ? route('admin.lahan.update', $lahan->id) : route('admin.lahan.store') }}" method="POST">
    @csrf @if(isset($lahan)) @method('PUT') @endif
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kode Lahan <span class="text-red-500">*</span></label>
                <input type="text" name="kode_lahan" value="{{ old('kode_lahan', $lahan->kode_lahan ?? $kodeLahan ?? '') }}" required class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Lahan</label>
                <input type="text" name="nama_lahan" value="{{ old('nama_lahan', $lahan->nama_lahan ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jenis Lahan <span class="text-red-500">*</span></label>
                <select name="jenis_lahan" required class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    @foreach(['Sawah','Ladang','Kebun','Tanah Pekarangan','Tanah Kering','Tanah Basah','Lainnya'] as $j)
                    <option {{ old('jenis_lahan', $lahan->jenis_lahan ?? '') == $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status Kepemilikan</label>
                <select name="status_kepemilikan" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    @foreach(['Milik Desa','Milik Negara','Milik Adat','Sengketa'] as $s)
                    <option {{ old('status_kepemilikan', $lahan->status_kepemilikan ?? 'Milik Desa') == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Luas</label>
                <input type="number" step="0.01" name="luas" value="{{ old('luas', $lahan->luas ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Satuan Luas</label>
                <select name="satuan_luas" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    @foreach(['m²','ha','are'] as $s)
                    <option {{ old('satuan_luas', $lahan->satuan_luas ?? 'm²') == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Dusun</label>
                <input type="text" name="dusun" value="{{ old('dusun', $lahan->dusun ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. Sertifikat</label>
                <input type="text" name="no_sertifikat" value="{{ old('no_sertifikat', $lahan->no_sertifikat ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nilai Perolehan (Rp)</label>
                <input type="number" name="nilai_perolehan" value="{{ old('nilai_perolehan', $lahan->nilai_perolehan ?? '') }}" min="0" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Perolehan</label>
                <input type="date" name="tanggal_perolehan" value="{{ old('tanggal_perolehan', isset($lahan) ? $lahan->tanggal_perolehan?->format('Y-m-d') : '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Alamat / Lokasi</label>
                <textarea name="alamat" rows="3" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary resize-none">{{ old('alamat', $lahan->alamat ?? '') }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Keterangan</label>
                <textarea name="keterangan" rows="3" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary resize-none">{{ old('keterangan', $lahan->keterangan ?? '') }}</textarea>
            </div>
        </div>
    </div>
    <div class="flex items-center gap-3 mt-5">
        <a href="{{ route('admin.lahan.index') }}" class="px-6 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary/90 shadow-md shadow-primary/25 flex items-center gap-2">
            <iconify-icon icon="solar:diskette-linear" width="16"></iconify-icon> {{ isset($lahan) ? 'Update Lahan' : 'Simpan Lahan' }}
        </button>
    </div>
</form>
@endsection
