@extends('layouts.admin')
@section('title', 'Detail Penduduk')
@section('breadcrumb')
<a href="{{ route('admin.penduduk.index') }}" class="hover:text-primary">Penduduk</a>
<iconify-icon icon="solar:alt-arrow-right-linear" width="14" class="mx-1.5"></iconify-icon>
<span class="text-primary font-semibold">{{ $penduduk->nama_lengkap }}</span>
@endsection

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-primary">Detail Penduduk</h1>
        <p class="text-sm text-gray-400 mt-0.5">NIK: {{ $penduduk->nik }}</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.penduduk.edit', $penduduk->id) }}" class="flex items-center gap-2 px-4 py-2 bg-amber-50 text-amber-700 border border-amber-200 rounded-xl text-sm font-medium hover:bg-amber-100">
            <iconify-icon icon="solar:pen-linear" width="16"></iconify-icon> Edit
        </a>
        <a href="{{ route('admin.penduduk.index') }}" class="flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-600 rounded-xl text-sm font-medium hover:bg-gray-200">
            <iconify-icon icon="solar:arrow-left-linear" width="16"></iconify-icon> Kembali
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    {{-- Profile Card --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 text-center">
        <div class="w-20 h-20 rounded-2xl bg-primary/10 flex items-center justify-center mx-auto mb-4">
            <span class="text-2xl font-bold text-primary">{{ strtoupper(substr($penduduk->nama_lengkap, 0, 2)) }}</span>
        </div>
        <h2 class="text-lg font-bold text-gray-800">{{ $penduduk->nama_lengkap }}</h2>
        <p class="text-sm text-gray-500 mt-1">{{ $penduduk->pekerjaan ?? 'Tidak diketahui' }}</p>
        <div class="mt-4 flex justify-center gap-2">
            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $penduduk->jenis_kelamin == 'L' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-pink-50 text-pink-700 border border-pink-200' }}">
                {{ $penduduk->jenis_kelamin_label }}
            </span>
            <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-200">
                {{ $penduduk->umur ?? '?' }} Tahun
            </span>
        </div>
    </div>

    {{-- Info Grid --}}
    <div class="lg:col-span-2 space-y-5">
        @php
        function infoItem($label, $value) {
            return '<div><p class="text-xs text-gray-400 font-medium mb-0.5">'.$label.'</p><p class="text-sm font-semibold text-gray-800">'.($value && $value !== '' ? $value : '<span class="text-gray-300">-</span>').'</p></div>';
        }
        @endphp
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h3 class="text-sm font-bold text-primary mb-4 uppercase tracking-wide">Data Kependudukan</h3>
            <div class="grid grid-cols-2 gap-4">
                {!! infoItem('NIK', $penduduk->nik) !!}
                {!! infoItem('No. KK', $penduduk->no_kk) !!}
                {!! infoItem('Tempat Lahir', $penduduk->tempat_lahir) !!}
                {!! infoItem('Tanggal Lahir', $penduduk->tanggal_lahir?->format('d F Y')) !!}
                {!! infoItem('Agama', $penduduk->agama) !!}
                {!! infoItem('Status Perkawinan', $penduduk->status_perkawinan) !!}
                {!! infoItem('Pendidikan', $penduduk->pendidikan_terakhir) !!}
                {!! infoItem('Status Tinggal', $penduduk->status_tinggal) !!}
                {!! infoItem('No. Telepon', $penduduk->no_telepon) !!}
                {!! infoItem('Email', $penduduk->email) !!}
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h3 class="text-sm font-bold text-primary mb-4 uppercase tracking-wide">Alamat</h3>
            <div class="grid grid-cols-2 gap-4">
                {!! infoItem('RT/RW', ($penduduk->rt && $penduduk->rw) ? $penduduk->rt.'/'.$penduduk->rw : null) !!}
                {!! infoItem('Dusun', $penduduk->dusun) !!}
                {!! infoItem('Desa', $penduduk->desa) !!}
                {!! infoItem('Kecamatan', $penduduk->kecamatan) !!}
                {!! infoItem('Kabupaten', $penduduk->kabupaten) !!}
                {!! infoItem('Provinsi', $penduduk->provinsi) !!}
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h3 class="text-sm font-bold text-primary mb-4 uppercase tracking-wide">Data Kesehatan</h3>
            <div class="grid grid-cols-2 gap-4">
                {!! infoItem('Golongan Darah', $penduduk->golongan_darah) !!}
                {!! infoItem('BPJS Kesehatan', $penduduk->bpjs_kesehatan.($penduduk->no_bpjs ? ' ('.$penduduk->no_bpjs.')' : '')) !!}
                {!! infoItem('Penerima Bansos', $penduduk->penerima_bansos) !!}
                {!! infoItem('Cacat Fisik', $penduduk->cacat_fisik) !!}
            </div>
        </div>
    </div>
</div>
@endsection
