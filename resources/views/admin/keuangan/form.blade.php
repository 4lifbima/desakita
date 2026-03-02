@extends('layouts.admin')
@section('title', isset($keuangan) ? 'Edit Transaksi' : 'Tambah Transaksi')
@section('breadcrumb')
<a href="{{ route('admin.keuangan.index') }}" class="hover:text-primary">Keuangan</a>
<iconify-icon icon="solar:alt-arrow-right-linear" width="14" class="mx-1.5"></iconify-icon>
<span class="text-primary font-semibold">{{ isset($keuangan) ? 'Edit' : 'Tambah' }}</span>
@endsection
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-primary">{{ isset($keuangan) ? 'Edit Transaksi' : 'Tambah Transaksi' }}</h1>
</div>
<form action="{{ isset($keuangan) ? route('admin.keuangan.update', $keuangan->id) : route('admin.keuangan.store') }}" method="POST">
    @csrf @if(isset($keuangan)) @method('PUT') @endif
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Transaksi <span class="text-red-500">*</span></label>
                <input type="text" name="nama_transaksi" value="{{ old('nama_transaksi', $keuangan->nama_transaksi ?? '') }}" required class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                @error('nama_transaksi')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                <select name="kategori_id" required class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    <option value="">Pilih Kategori</option>
                    @foreach($kategori->groupBy('tipe') as $tipe => $items)
                    <optgroup label="{{ $tipe }}">
                        @foreach($items as $k)
                        <option value="{{ $k->id }}" {{ old('kategori_id', isset($keuangan) ? $keuangan->kategori_id : '') == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                        @endforeach
                    </optgroup>
                    @endforeach
                </select>
                @error('kategori_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal" value="{{ old('tanggal', isset($keuangan) ? $keuangan->tanggal?->format('Y-m-d') : date('Y-m-d')) }}" required class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kode Transaksi</label>
                <input type="text" name="kode_transaksi" value="{{ old('kode_transaksi', $keuangan->kode_transaksi ?? $kodeTransaksi ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jumlah (Rp) <span class="text-red-500">*</span></label>
                <input type="number" name="jumlah" value="{{ old('jumlah', $keuangan->jumlah ?? '') }}" required min="0" step="1000" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                @error('jumlah')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status</label>
                <select name="status" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    @foreach(['Draft','Disetujui','Ditolak'] as $s)
                    <option {{ old('status', $keuangan->status ?? 'Draft') == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Sumber Dana</label>
                <input type="text" name="sumber" value="{{ old('sumber', $keuangan->sumber ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Penerima</label>
                <input type="text" name="penerima" value="{{ old('penerima', $keuangan->penerima ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Keterangan</label>
                <textarea name="keterangan" rows="3" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary resize-none">{{ old('keterangan', $keuangan->keterangan ?? '') }}</textarea>
            </div>
        </div>
    </div>
    <div class="flex items-center gap-3 mt-5">
        <a href="{{ route('admin.keuangan.index') }}" class="px-6 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary/90 shadow-md shadow-primary/25 flex items-center gap-2">
            <iconify-icon icon="solar:diskette-linear" width="16"></iconify-icon>
            {{ isset($keuangan) ? 'Update Transaksi' : 'Simpan Transaksi' }}
        </button>
    </div>
</form>
@endsection
