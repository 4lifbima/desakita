<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AparatDesa extends Model
{
    protected $table = 'aparat_desa';

    protected $fillable = [
        'penduduk_id', 'jabatan', 'pangkat', 'golongan', 'nomor_sk',
        'tanggal_sk', 'tanggal_pelantikan', 'masa_jabatan_mulai',
        'masa_jabatan_selesai', 'status', 'keterangan', 'created_by', 'updated_by'
    ];

    protected $casts = [
        'tanggal_sk' => 'date',
        'tanggal_pelantikan' => 'date',
        'masa_jabatan_mulai' => 'date',
        'masa_jabatan_selesai' => 'date',
    ];

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class);
    }

    public function riwayatJabatan()
    {
        return $this->hasMany(RiwayatJabatan::class, 'aparat_id');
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
