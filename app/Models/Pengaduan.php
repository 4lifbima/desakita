<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $table = 'pengaduan';

    protected $fillable = [
        'no_tiket', 'penduduk_id', 'kategori_id', 'judul', 'isi_pengaduan',
        'lampiran', 'prioritas', 'status', 'tanggapan',
        'ditanggapi_oleh', 'tanggal_ditanggapi'
    ];

    protected $casts = [
        'tanggal_ditanggapi' => 'datetime',
    ];

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class);
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriPengaduan::class, 'kategori_id');
    }

    public function ditanggapiOleh()
    {
        return $this->belongsTo(User::class, 'ditanggapi_oleh');
    }

    public function logPengaduan()
    {
        return $this->hasMany(LogPengaduan::class);
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'Menunggu' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
            'Diproses' => 'bg-blue-100 text-blue-700 border-blue-200',
            'Selesai' => 'bg-green-100 text-green-700 border-green-200',
            'Ditolak' => 'bg-red-100 text-red-700 border-red-200',
        ];
        return $badges[$this->status] ?? 'bg-gray-100 text-gray-700 border-gray-200';
    }

    public function getPrioritasBadgeAttribute()
    {
        $badges = [
            'Rendah' => 'bg-gray-100 text-gray-700 border-gray-200',
            'Sedang' => 'bg-blue-100 text-blue-700 border-blue-200',
            'Tinggi' => 'bg-orange-100 text-orange-700 border-orange-200',
            'Darurat' => 'bg-red-100 text-red-700 border-red-200',
        ];
        return $badges[$this->prioritas] ?? 'bg-gray-100 text-gray-700 border-gray-200';
    }
}
