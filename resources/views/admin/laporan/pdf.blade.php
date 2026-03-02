<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan {{ $jenis }} – DESAKITA</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #34613B; padding-bottom: 15px; }
        .header h1 { font-size: 16px; font-weight: bold; color: #34613B; margin: 0 0 4px; }
        .header p { font-size: 11px; color: #555; margin: 2px 0; }
        .info-box { background: #f0fdf4; border: 1px solid #d1fae5; border-radius: 6px; padding: 10px 15px; margin-bottom: 15px; }
        .info-box p { margin: 2px 0; font-size: 10px; color: #065f46; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        thead th { background-color: #34613B; color: #fff; padding: 8px 10px; text-align: left; font-size: 10px; font-weight: bold; }
        tbody tr:nth-child(even) { background: #f9fafb; }
        tbody td { padding: 7px 10px; border-bottom: 1px solid #e5e7eb; font-size: 10px; }
        .footer { margin-top: 30px; padding-top: 15px; border-top: 1px solid #d1d5db; display: flex; justify-content: space-between; }
        .footer .sign-box { text-align: center; }
        .footer .sign-box p { margin: 2px 0; font-size: 10px; }
        .footer .sign-line { width: 150px; border-top: 1px solid #333; margin: 50px auto 5px; }
        .page-info { text-align: center; font-size: 9px; color: #aaa; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN {{ strtoupper($jenis) }}</h1>
        <p>{{ \App\Models\Setting::get('nama_desa', 'Desa') }}, {{ \App\Models\Setting::get('kecamatan', 'Kecamatan') }}</p>
        <p>Periode: {{ $laporan->periode_mulai?->format('d F Y') }} – {{ $laporan->periode_selesai?->format('d F Y') }}</p>
    </div>

    <div class="info-box">
        <p><strong>Judul:</strong> {{ $laporan->judul }}</p>
        <p><strong>Jenis Laporan:</strong> {{ $laporan->jenis_laporan }}</p>
        <p><strong>Digenerate oleh:</strong> {{ $laporan->createdBy?->name ?? '-' }}</p>
        <p><strong>Tanggal Generate:</strong> {{ now()->format('d F Y H:i') }}</p>
    </div>

    @if($jenis == 'Penduduk')
    <table>
        <thead><tr><th>No</th><th>Nama</th><th>NIK</th><th>JK</th><th>Umur</th><th>Agama</th><th>Pekerjaan</th><th>Dusun</th></tr></thead>
        <tbody>
            @foreach($data as $i => $p)
            <tr>
                <td>{{ $i+1 }}</td><td>{{ $p->nama_lengkap }}</td><td>{{ $p->nik }}</td>
                <td>{{ $p->jenis_kelamin_label }}</td><td>{{ $p->umur ?? '-' }}</td>
                <td>{{ $p->agama }}</td><td>{{ $p->pekerjaan }}</td><td>{{ $p->dusun }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @elseif($jenis == 'Keuangan')
    <table>
        <thead><tr><th>No</th><th>Tanggal</th><th>Nama Transaksi</th><th>Kategori</th><th>Tipe</th><th>Jumlah</th><th>Status</th></tr></thead>
        <tbody>
            @foreach($data as $i => $k)
            <tr>
                <td>{{ $i+1 }}</td><td>{{ $k->tanggal?->format('d/m/Y') }}</td><td>{{ $k->nama_transaksi }}</td>
                <td>{{ $k->kategori?->nama_kategori }}</td><td>{{ $k->kategori?->tipe }}</td>
                <td>Rp {{ number_format($k->jumlah, 0, ',', '.') }}</td><td>{{ $k->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p>Data: {{ $data->count() }} item(s)</p>
    @endif

    <div class="footer">
        <div class="sign-box">
            <p>Mengetahui,</p>
            <p>Kepala Desa</p>
            <div class="sign-line"></div>
            <p><strong>{{ \App\Models\Setting::get('nama_kepala_desa', '...') }}</strong></p>
        </div>
        <div class="sign-box">
            <p>Dibuat oleh,</p>
            <p>{{ $laporan->createdBy?->name ?? '-' }}</p>
            <div class="sign-line"></div>
            <p><strong>{{ $laporan->createdBy?->name ?? '-' }}</strong></p>
        </div>
    </div>
    <p class="page-info">Dicetak pada {{ now()->format('d F Y H:i') }} – DESAKITA Sistem Informasi Manajemen Desa</p>
</body>
</html>
