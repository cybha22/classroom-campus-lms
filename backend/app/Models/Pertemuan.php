<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pertemuan extends Model
{
    protected $table = 'pertemuan';
    public $timestamps = false;

    protected $fillable = [
        'kelas_id',
        'minggu_ke',
        'tanggal',
        'batas_presensi',
        'is_open',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'batas_presensi' => 'datetime',
            'is_open' => 'boolean',
        ];
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function presensi()
    {
        return $this->hasMany(Presensi::class, 'pertemuan_id');
    }
}
