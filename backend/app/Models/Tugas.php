<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas';
    public $timestamps = false;

    protected $fillable = [
        'kelas_id',
        'judul',
        'deskripsi',
        'jenis',
        'batas_upload',
        'batas_keterlambatan',
        'file_pendukung',
    ];

    protected function casts(): array
    {
        return [
            'batas_upload' => 'datetime',
            'batas_keterlambatan' => 'datetime',
        ];
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function pengumpulan()
    {
        return $this->hasMany(PengumpulanTugas::class, 'tugas_id');
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'tugas_id');
    }
}
