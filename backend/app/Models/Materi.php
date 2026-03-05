<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $table = 'materi';
    public $timestamps = false;

    protected $fillable = [
        'silabus_id',
        'nama_file',
        'file_path',
    ];

    public function silabus()
    {
        return $this->belongsTo(Silabus::class, 'silabus_id');
    }
}
