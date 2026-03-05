<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Silabus extends Model
{
    protected $table = 'silabus';
    public $timestamps = false;

    protected $fillable = [
        'kelas_id',
        'minggu_ke',
        'capaian_pembelajaran',
        'rencana_pembelajaran',
        'mode',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function materi()
    {
        return $this->hasMany(Materi::class, 'silabus_id');
    }
}
