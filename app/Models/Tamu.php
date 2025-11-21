<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    use HasFactory;

    protected $table = 'tamu';

    protected $fillable = [
        'nama',
        'email',
        'telepon',
        'perusahaan',
        'tujuan',
        'orang_yang_ditemui',
        'catatan',
        'status',
        'waktu_masuk',
        'waktu_keluar'
    ];

    protected $casts = [
        'waktu_masuk' => 'datetime',
        'waktu_keluar' => 'datetime',
    ];

     public function scopeMenunggu($query)
    {
        return $query->where('status', 'menunggu');
    }

    public function scopeHariIni($query)
    {
        return $query->whereDate('waktu_masuk', today());
    }

    public function getBadgeStatusAttribute()
    {
        return match($this->status) {
            'menunggu' => '<span class="badge bg-warning">Menunggu</span>',
            'meeting' => '<span class="badge bg-primary">Sedang Meeting</span>',
            'selesai' => '<span class="badge bg-success">Selesai</span>',
            default => '<span class="badge bg-secondary">Tidak Diketahui</span>'
        };
    }
}
