<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';
    public $timestamps = false;
    protected $fillable = [
        'user_id', 'aksi', 'modul', 'data_id', 'keterangan', 'ip_address', 'user_agent', 'created_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
