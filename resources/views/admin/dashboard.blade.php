@extends('layouts.admin')
@section('title', 'Dashboard')
@section('breadcrumb')<span class="text-primary font-semibold">Dashboard Overview</span>@endsection

@section('content')
{{-- Header --}}
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-primary tracking-tight">Ringkasan Desa</h1>
        <p class="text-sm text-gray-400 mt-0.5">Update terakhir: {{ now()->translatedFormat('l, d F Y') }}</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.laporan.index') }}" class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 shadow-sm transition-all">
            <iconify-icon icon="solar:file-download-linear" width="16"></iconify-icon> Unduh Laporan
        </a>
        <a href="{{ route('admin.penduduk.create') }}" class="flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary/90 shadow-lg shadow-primary/25 transition-all">
            <iconify-icon icon="solar:add-circle-linear" width="16"></iconify-icon> Input Data
        </a>
    </div>
</div>

{{-- Stats Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    @php
    $cards = [
        ['icon'=>'solar:users-group-two-rounded-linear','label'=>'Total Penduduk','value'=> number_format($totalPenduduk),'unit'=>'Jiwa','badge'=>'+2.4%','badge_class'=>'text-green-600 bg-green-50 border-green-100','icon_bg'=>'bg-primary/8 text-primary','hover_icon'=>'group-hover:bg-primary group-hover:text-white'],
        ['icon'=>'solar:wallet-linear','label'=>'Dana Desa (Pemasukan)','value'=>'Rp '.number_format($pemasukan/1000000,1),'unit'=>'jt','badge'=>date('Y'),'badge_class'=>'text-gray-500 bg-gray-50 border-gray-100','icon_bg'=>'bg-blue-50 text-blue-600','hover_icon'=>'group-hover:bg-blue-600 group-hover:text-white'],
        ['icon'=>'solar:clipboard-check-linear','label'=>'Aparat Aktif','value'=> number_format($totalAparat),'unit'=>'Orang','badge'=>'Aktif','badge_class'=>'text-orange-600 bg-orange-50 border-orange-100','icon_bg'=>'bg-orange-50 text-orange-500','hover_icon'=>'group-hover:bg-orange-500 group-hover:text-white'],
        ['icon'=>'solar:mailbox-linear','label'=>'Pengaduan Masuk','value'=> number_format($totalPengaduan),'unit'=>'Total','badge'=>$pengaduanPending.' Baru','badge_class'=>'text-purple-600 bg-purple-50 border-purple-100','icon_bg'=>'bg-purple-50 text-purple-600','hover_icon'=>'group-hover:bg-purple-600 group-hover:text-white'],
    ];
    @endphp
    @foreach($cards as $c)
    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(52,97,59,0.06)] hover:shadow-[0_8px_25px_-5px_rgba(52,97,59,0.10)] hover:-translate-y-0.5 transition-all duration-300 group">
        <div class="flex justify-between items-start mb-4">
            <div class="w-10 h-10 rounded-xl {{ $c['icon_bg'] }} flex items-center justify-center {{ $c['hover_icon'] }} transition-colors">
                <iconify-icon icon="{{ $c['icon'] }}" width="22"></iconify-icon>
            </div>
            <span class="flex items-center text-xs font-medium {{ $c['badge_class'] }} px-2.5 py-1 rounded-full border">{{ $c['badge'] }}</span>
        </div>
        <p class="text-gray-500 text-xs font-medium">{{ $c['label'] }}</p>
        <p class="text-2xl font-bold text-gray-800 mt-1 tracking-tight">{{ $c['value'] }} <span class="text-sm font-normal text-gray-400">{{ $c['unit'] }}</span></p>
    </div>
    @endforeach
</div>

{{-- Main Grid --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
    {{-- Statistik Chart --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-base font-bold text-primary tracking-tight">Statistik Kependudukan</h2>
                <p class="text-xs text-gray-400 mt-0.5">Distribusi usia penduduk desa</p>
            </div>
        </div>
        <div class="grid grid-cols-7 gap-2 h-48 items-end">
            @php
            $maxUsia = max(array_values($usia)) ?: 1;
            $uColors = ['bg-primary','bg-secondary','bg-blue-400','bg-indigo-400','bg-purple-400','bg-orange-400','bg-pink-400'];
            $i = 0;
            @endphp
            @foreach($usia as $label => $count)
            <div class="flex flex-col items-center gap-1.5">
                <span class="text-xs font-semibold text-gray-600">{{ $count }}</span>
                <div class="w-full {{ $uColors[$i] }} rounded-t-lg transition-all hover:opacity-80" style="height: {{ max(8, round(($count/$maxUsia)*160)) }}px"></div>
                <span class="text-[10px] text-gray-400 font-medium">{{ $label }}</span>
            </div>
            @php $i++; @endphp
            @endforeach
        </div>
        <div class="mt-4 pt-4 border-t border-gray-100 flex gap-6">
            <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-blue-400"></div><span class="text-xs text-gray-500">Laki-laki: <strong class="text-gray-700">{{ number_format($totalLaki) }}</strong></span></div>
            <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-pink-400"></div><span class="text-xs text-gray-500">Perempuan: <strong class="text-gray-700">{{ number_format($totalPerempuan) }}</strong></span></div>
            <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-gray-300"></div><span class="text-xs text-gray-500">KK: <strong class="text-gray-700">{{ number_format($totalKeluarga) }}</strong></span></div>
        </div>
    </div>

    {{-- Right Column --}}
    <div class="space-y-5">
        {{-- Realisasi Anggaran --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h2 class="text-base font-bold text-primary mb-4">Realisasi Anggaran</h2>
            @php
            $anggaran = [
                ['label'=>'Pemasukan','val'=>$pemasukan,'color'=>'bg-primary','tcol'=>'text-primary','total'=>max($pemasukan,1)],
                ['label'=>'Pengeluaran','val'=>$pengeluaran,'color'=>'bg-orange-400','tcol'=>'text-orange-500','total'=>max($pemasukan,1)],
            ];
            @endphp
            @foreach($anggaran as $a)
            <div class="mb-3">
                <div class="flex justify-between text-xs mb-1.5">
                    <span class="text-gray-600 font-medium">{{ $a['label'] }}</span>
                    <span class="{{ $a['tcol'] }} font-semibold">Rp {{ number_format($a['val']/1000000,1) }}jt</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2">
                    <div class="{{ $a['color'] }} h-2 rounded-full transition-all" style="width:{{ min(100, $pemasukan > 0 ? round($a['val']/$pemasukan*100) : 0) }}%"></div>
                </div>
            </div>
            @endforeach
            <div class="mt-4 pt-3 border-t border-gray-100 flex items-center gap-3">
                <div class="bg-green-50 text-green-600 p-2 rounded-lg">
                    <iconify-icon icon="solar:bill-check-linear" width="18"></iconify-icon>
                </div>
                <div>
                    <p class="text-[10px] text-gray-400">Saldo</p>
                    <p class="text-sm font-bold text-gray-800">Rp {{ number_format($pemasukan - $pengeluaran, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        {{-- Agenda Desa --}}
        <div class="bg-primary text-white rounded-2xl p-5 relative overflow-hidden">
            <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white/8"></div>
            <h2 class="text-base font-bold mb-4 relative z-10">Agenda Desa</h2>
            <div class="space-y-2 relative z-10">
                @forelse($kegiatanAkandatang as $k)
                <div class="flex gap-3 items-start bg-white/10 p-3 rounded-xl border border-white/8">
                    <div class="bg-white text-primary text-[10px] font-bold px-2 py-1 rounded-lg text-center min-w-[36px] leading-tight">
                        {{ $k->tanggal_mulai?->format('d') }}<br>{{ $k->tanggal_mulai?->format('M') }}
                    </div>
                    <div>
                        <p class="text-sm font-semibold">{{ $k->nama_kegiatan }}</p>
                        <p class="text-xs text-white/60">{{ $k->tempat ?? 'Lokasi TBD' }}</p>
                    </div>
                </div>
                @empty
                <div class="text-center py-4">
                    <iconify-icon icon="solar:calendar-linear" width="32" class="text-white/30 mx-auto mb-2"></iconify-icon>
                    <p class="text-xs text-white/50">Belum ada agenda</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Pengaduan Terbaru --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h2 class="text-base font-bold text-primary">Pengaduan Terbaru</h2>
        <a href="{{ route('admin.pengaduan.index') }}" class="text-sm text-primary font-medium hover:underline">Lihat Semua →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/70 border-b border-gray-100 text-[11px] uppercase tracking-wider text-gray-400 font-semibold">
                    <th class="px-5 py-3.5">No. Tiket</th>
                    <th class="px-5 py-3.5">Pelapor</th>
                    <th class="px-5 py-3.5">Judul</th>
                    <th class="px-5 py-3.5">Prioritas</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-sm">
                @forelse($pengaduanTerbaru as $p)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-5 py-4 font-mono text-xs text-gray-500">{{ $p->no_tiket }}</td>
                    <td class="px-5 py-4 font-medium text-gray-800">{{ $p->penduduk?->nama_lengkap ?? 'Anonim' }}</td>
                    <td class="px-5 py-4 text-gray-600 max-w-xs truncate">{{ $p->judul }}</td>
                    <td class="px-5 py-4">
                        @php $pColors=['Rendah'=>'bg-gray-100 text-gray-700','Sedang'=>'bg-blue-50 text-blue-700','Tinggi'=>'bg-orange-50 text-orange-700','Darurat'=>'bg-red-50 text-red-700']; @endphp
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $pColors[$p->prioritas] ?? 'bg-gray-100 text-gray-700' }}">{{ $p->prioritas }}</span>
                    </td>
                    <td class="px-5 py-4">
                        @php $sColors=['Menunggu'=>'bg-yellow-50 text-yellow-700 border-yellow-200','Diproses'=>'bg-blue-50 text-blue-700 border-blue-200','Selesai'=>'bg-green-50 text-green-700 border-green-200','Ditolak'=>'bg-red-50 text-red-700 border-red-200']; @endphp
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium border {{ $sColors[$p->status] ?? '' }}">{{ $p->status }}</span>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <a href="{{ route('admin.pengaduan.show', $p->id) }}" class="text-primary hover:underline text-xs font-medium">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-10 text-center text-gray-400 text-sm">Belum ada pengaduan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
