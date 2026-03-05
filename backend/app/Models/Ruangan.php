<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    protected $table = 'ruangan';
    public $timestamps = false;

    protected $fillable = [
        'kode',
        'gedung',
    ];

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'ruangan_id');
    }
}
