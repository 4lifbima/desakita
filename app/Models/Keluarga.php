<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keluarga extends Model
{
    protected $table = 'keluarga';

    protected $fillable = [
        'no_kk', 'kepala_keluarga_id', 'alamat', 'rt', 'rw', 'dusun', 'desa',
        'kecamatan', 'kabupaten', 'provinsi', 'kode_pos',
        'status_tempat_tinggal', 'listrik', 'luas_bangunan', 'luas_tanah'
    ];

    public function kepalaKeluarga()
    {
        return $this->belongsTo(Penduduk::class, 'kepala_keluarga_id');
    }

    public function anggota()
    {
        return $this->belongsToMany(Penduduk::class, 'hubungan_keluarga')
                    ->withPivot('status_hubungan')
                    ->withTimestamps();
    }
}
