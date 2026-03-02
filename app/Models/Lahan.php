<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lahan extends Model
{
    protected $table = 'lahan';

    protected $fillable = [
        'kode_lahan', 'nama_lahan', 'jenis_lahan', 'luas', 'satuan_luas',
        'alamat', 'dusun', 'rt', 'rw', 'status_kepemilikan', 'no_sertifikat',
        'tanggal_perolehan', 'nilai_perolehan', 'penggunaan_saat_ini',
        'batas_utara', 'batas_timur', 'batas_selatan', 'batas_barat',
        'titik_koordinat', 'foto', 'dokumen', 'keterangan', 'created_by', 'updated_by'
    ];

    protected $casts = [
        'tanggal_perolehan' => 'date',
        'nilai_perolehan' => 'decimal:2',
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
