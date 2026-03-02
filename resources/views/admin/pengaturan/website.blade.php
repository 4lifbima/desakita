@extends('layouts.admin')
@section('title', 'Pengaturan Website')
@section('breadcrumb')
<a href="{{ route('admin.pengaturan.profile') }}" class="hover:text-primary">Pengaturan</a>
<iconify-icon icon="solar:alt-arrow-right-linear" width="14" class="mx-1.5"></iconify-icon>
<span class="text-primary font-semibold">Website</span>
@endsection
@section('content')
<div class="mb-6"><h1 class="text-2xl font-bold text-primary">Pengaturan Website & Informasi Desa</h1></div>
<form action="{{ route('admin.pengaturan.website.update') }}" method="POST">
    @csrf @method('PUT')
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            @foreach([
                ['nama_desa','Nama Desa'],['kecamatan','Kecamatan'],['kabupaten','Kabupaten/Kota'],
                ['provinsi','Provinsi'],['kode_pos','Kode Pos'],['telepon','No. Telepon'],
                ['email','Email Desa'],['website','Website'],['nama_kepala_desa','Nama Kepala Desa'],
            ] as [$key, $label])
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">{{ $label }}</label>
                <input type="text" name="{{ $key }}" value="{{ old($key, $settings[$key] ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            @endforeach
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Alamat Kantor Desa</label>
                <textarea name="alamat_kantor" rows="3" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary resize-none">{{ old('alamat_kantor', $settings['alamat_kantor'] ?? '') }}</textarea>
            </div>
        </div>
        <div class="flex justify-end mt-5">
            <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary/90 shadow-md shadow-primary/25 flex items-center gap-2">
                <iconify-icon icon="solar:diskette-linear" width="16"></iconify-icon> Simpan Pengaturan
            </button>
        </div>
    </div>
</form>
@endsection
