@extends('layouts.admin')
@section('title', 'Detail Pengaduan')
@section('breadcrumb')
<a href="{{ route('admin.pengaduan.index') }}" class="hover:text-primary">Pengaduan</a>
<iconify-icon icon="solar:alt-arrow-right-linear" width="14" class="mx-1.5"></iconify-icon>
<span class="text-primary font-semibold">{{ $pengaduan->no_tiket }}</span>
@endsection
@section('content')
<div class="flex items-center justify-between mb-6">
    <div><h1 class="text-2xl font-bold text-primary">Detail Pengaduan</h1><p class="text-sm text-gray-400 mt-0.5">{{ $pengaduan->no_tiket }}</p></div>
    <a href="{{ route('admin.pengaduan.index') }}" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-xl text-sm font-medium hover:bg-gray-200">← Kembali</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    {{-- Detail Card --}}
    <div class="lg:col-span-2 space-y-5">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-start justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-800">{{ $pengaduan->judul }}</h2>
                @php $sColors=['Menunggu'=>'bg-yellow-50 text-yellow-700 border-yellow-200','Diproses'=>'bg-blue-50 text-blue-700 border-blue-200','Selesai'=>'bg-green-50 text-green-700 border-green-200','Ditolak'=>'bg-red-50 text-red-700 border-red-200']; @endphp
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium border {{ $sColors[$pengaduan->status] ?? '' }}">{{ $pengaduan->status }}</span>
            </div>
            <div class="grid grid-cols-2 gap-4 mb-4 text-sm">
                <div><span class="text-xs text-gray-400">Pelapor:</span><p class="font-semibold text-gray-800">{{ $pengaduan->penduduk?->nama_lengkap ?? 'Anonim' }}</p></div>
                <div><span class="text-xs text-gray-400">Kategori:</span><p class="font-semibold text-gray-800">{{ $pengaduan->kategori?->nama_kategori ?? '-' }}</p></div>
                <div><span class="text-xs text-gray-400">Prioritas:</span><p class="font-semibold text-gray-800">{{ $pengaduan->prioritas }}</p></div>
                <div><span class="text-xs text-gray-400">Tanggal:</span><p class="font-semibold text-gray-800">{{ $pengaduan->created_at->format('d F Y') }}</p></div>
            </div>
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-xs text-gray-400 mb-2 font-medium">Isi Pengaduan:</p>
                <p class="text-sm text-gray-700 leading-relaxed">{{ $pengaduan->isi_pengaduan }}</p>
            </div>
        </div>

        {{-- Response Form --}}
        @if(!in_array($pengaduan->status, ['Selesai','Ditolak']))
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-base font-bold text-primary mb-4">Berikan Tanggapan</h3>
            <form action="{{ route('admin.pengaduan.tanggapan', $pengaduan->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status Baru</label>
                    <select name="status" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                        @foreach(['Diproses','Selesai','Ditolak'] as $s)
                        <option {{ $pengaduan->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggapan</label>
                    <textarea name="tanggapan" rows="5" required class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary resize-none">{{ $pengaduan->tanggapan }}</textarea>
                </div>
                <button type="submit" class="w-full py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary/90 shadow-md shadow-primary/25">Kirim Tanggapan</button>
            </form>
        </div>
        @elseif($pengaduan->tanggapan)
        <div class="bg-green-50 rounded-2xl border border-green-200 p-6">
            <h3 class="text-sm font-bold text-green-700 mb-2">Tanggapan:</h3>
            <p class="text-sm text-green-800">{{ $pengaduan->tanggapan }}</p>
            <p class="text-xs text-green-500 mt-2">Oleh: {{ $pengaduan->ditanggapiOleh?->name ?? '-' }} – {{ $pengaduan->tanggal_ditanggapi?->format('d F Y H:i') }}</p>
        </div>
        @endif
    </div>

    {{-- Timeline --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h3 class="text-sm font-bold text-primary mb-4">Riwayat Status</h3>
        <div class="space-y-3">
            @forelse($pengaduan->logPengaduan as $log)
            <div class="flex gap-3">
                <div class="w-8 h-8 rounded-full bg-primary/10 flex-shrink-0 flex items-center justify-center">
                    <div class="w-2 h-2 rounded-full bg-primary"></div>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-800">{{ $log->status }}</p>
                    <p class="text-xs text-gray-500">{{ $log->keterangan }}</p>
                    <p class="text-[10px] text-gray-400">{{ $log->created_at?->format('d/m/Y H:i') }} – {{ $log->user?->name }}</p>
                </div>
            </div>
            @empty
            <p class="text-xs text-gray-400 text-center py-4">Belum ada riwayat status</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
