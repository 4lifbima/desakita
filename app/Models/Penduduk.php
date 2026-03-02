<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Penduduk extends Model
{
    use SoftDeletes;

    protected $table = 'penduduk';

    protected $fillable = [
        'nik', 'no_kk', 'nama_lengkap', 'gelar_depan', 'gelar_belakang',
        'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'golongan_darah',
        'agama', 'status_perkawinan', 'pekerjaan', 'pendidikan_terakhir',
        'nama_ibu', 'nama_ayah', 'status_hubungan_keluarga', 'kewarganegaraan',
        'no_paspor', 'no_kitas', 'alamat_ktp', 'alamat_domisili', 'rt', 'rw',
        'dusun', 'desa', 'kecamatan', 'kabupaten', 'provinsi', 'kode_pos',
        'no_telepon', 'email', 'status_tinggal', 'cacat_fisik', 'penyakit_kronis',
        'akseptor_kb', 'jenis_kb', 'bpjs_kesehatan', 'no_bpjs',
        'penerima_bansos', 'jenis_bansos', 'created_by', 'updated_by'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function keluarga()
    {
        return $this->belongsToMany(Keluarga::class, 'hubungan_keluarga')
                    ->withPivot('status_hubungan')
                    ->withTimestamps();
    }

    public function keluargaSebagaiKepala()
    {
        return $this->hasOne(Keluarga::class, 'kepala_keluarga_id');
    }

    public function aparatDesa()
    {
        return $this->hasOne(AparatDesa::class);
    }

    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getUmurAttribute()
    {
        if ($this->tanggal_lahir) {
            return $this->tanggal_lahir->age;
        }
        return null;
    }

    public function getJenisKelaminLabelAttribute()
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function scopeByDusun($query, $dusun)
    {
        return $query->where('dusun', $dusun);
    }
}
