<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aset extends Model
{
    protected $table = 'aset';

    protected $fillable = [
        'kategori_id', 'kode_aset', 'nama_aset', 'jenis', 'tanggal_perolehan',
        'nilai_perolehan', 'nilai_buku', 'kondisi', 'lokasi', 'luas', 'satuan',
        'jumlah', 'keterangan', 'status', 'foto', 'created_by', 'updated_by'
    ];

    protected $casts = [
        'tanggal_perolehan' => 'date',
        'nilai_perolehan' => 'decimal:2',
        'nilai_buku' => 'decimal:2',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriAset::class, 'kategori_id');
    }

    public function penggunaan()
    {
        return $this->hasMany(PenggunaanAset::class, 'aset_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
