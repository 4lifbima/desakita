<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keuangan extends Model
{
    protected $table = 'keuangan';

    protected $fillable = [
        'kategori_id', 'kode_transaksi', 'nama_transaksi', 'tanggal', 'jumlah',
        'sumber', 'penerima', 'bukti_transfer', 'keterangan', 'status',
        'disetujui_oleh', 'tanggal_disetujui', 'created_by', 'updated_by'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'tanggal_disetujui' => 'datetime',
        'jumlah' => 'decimal:2',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriKeuangan::class, 'kategori_id');
    }

    public function disetujuiOleh()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getJumlahFormattedAttribute()
    {
        return 'Rp ' . number_format($this->jumlah, 0, ',', '.');
    }
}
