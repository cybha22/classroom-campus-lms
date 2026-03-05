<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';
    public $timestamps = false;

    protected $fillable = [
        'kode_kelas',
        'mata_kuliah_id',
        'dosen_nip',
        'tahun_ajaran_id',
        'ruangan_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'mode',
        'kapasitas',
        'jumlah_minggu',
    ];

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'mata_kuliah_id');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_nip', 'nip');
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }

    public function kelasMahasiswa()
    {
        return $this->hasMany(KelasMahasiswa::class, 'kelas_id');
    }

    public function mahasiswa()
    {
        return $this->belongsToMany(Mahasiswa::class, 'kelas_mahasiswa', 'kelas_id', 'mahasiswa_npm');
    }

    public function pertemuan()
    {
        return $this->hasMany(Pertemuan::class, 'kelas_id');
    }

    public function silabus()
    {
        return $this->hasMany(Silabus::class, 'kelas_id');
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'kelas_id');
    }

    public function forumPost()
    {
        return $this->hasMany(ForumPost::class, 'kelas_id');
    }
}
