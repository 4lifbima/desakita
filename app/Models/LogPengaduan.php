<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogPengaduan extends Model
{
    protected $table = 'log_pengaduan';
    public $timestamps = false;
    protected $fillable = ['pengaduan_id', 'status', 'keterangan', 'user_id', 'created_at'];

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
