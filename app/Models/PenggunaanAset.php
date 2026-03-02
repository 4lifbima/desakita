<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenggunaanAset extends Model
{
    protected $table = 'penggunaan_aset';
    protected $fillable = [
        'aset_id', 'pengguna', 'departemen', 'tanggal_mulai', 'tanggal_selesai', 'keperluan', 'status'
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function aset()
    {
        return $this->belongsTo(Aset::class);
    }
}
