<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'user_id', 'nik', 'no_kk', 'nama_lengkap', 'tempat_lahir', 'tanggal_lahir',
        'jenis_kelamin', 'agama', 'status_perkawinan', 'pekerjaan', 'pendidikan',
        'alamat', 'rt', 'rw', 'dusun', 'desa', 'kecamatan', 'kabupaten',
        'provinsi', 'kode_pos', 'no_telepon', 'foto'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
