<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Models\ProgramStudi;
use App\Models\TahunAjaran;
use App\Models\Ruangan;
use App\Models\MataKuliah;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Kelas;
use App\Models\KelasMahasiswa;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'email' => 'admin@classroom.ac.id',
            'nama' => 'Administrator',
            'password' => 'admin123',
        ]);

        $prodiSI = ProgramStudi::create(['kode' => 'SI', 'nama' => 'Sistem Informasi']);
        $prodiTI = ProgramStudi::create(['kode' => 'TI', 'nama' => 'Teknik Informatika']);
        ProgramStudi::create(['kode' => 'MI', 'nama' => 'Manajemen Informatika']);

        $taAktif = TahunAjaran::create(['nama' => '2025/2026', 'semester' => 'Genap', 'is_aktif' => true]);
        TahunAjaran::create(['nama' => '2025/2026', 'semester' => 'Gasal', 'is_aktif' => false]);
        TahunAjaran::create(['nama' => '2024/2025', 'semester' => 'Genap', 'is_aktif' => false]);

        $r1 = Ruangan::create(['kode' => 'H2303', 'gedung' => 'Gedung H']);
        $r2 = Ruangan::create(['kode' => 'H3103', 'gedung' => 'Gedung H']);
        $r3 = Ruangan::create(['kode' => 'H2201', 'gedung' => 'Gedung H']);
        Ruangan::create(['kode' => 'G301', 'gedung' => 'Gedung G']);
        Ruangan::create(['kode' => 'G302', 'gedung' => 'Gedung G']);

        $mk1 = MataKuliah::create(['kode' => 'MK001', 'nama' => 'Pemrograman Web', 'sks' => 3]);
        $mk2 = MataKuliah::create(['kode' => 'MK002', 'nama' => 'Basis Data', 'sks' => 3]);
        $mk3 = MataKuliah::create(['kode' => 'MK003', 'nama' => 'Algoritma & Pemrograman', 'sks' => 4]);
        $mk4 = MataKuliah::create(['kode' => 'MK004', 'nama' => 'Jaringan Komputer', 'sks' => 3]);
        $mk5 = MataKuliah::create(['kode' => 'MK005', 'nama' => 'Rekayasa Perangkat Lunak', 'sks' => 3]);

        $d1 = Dosen::create([
            'nip' => '198501012010011001',
            'nama' => 'Dr. Budi Santoso',
            'gelar' => 'S.Kom., M.Kom.',
            'email' => 'budi@classroom.ac.id',
            'password' => 'dosen123',
            'no_telp' => '08123456789',
        ]);

        $d2 = Dosen::create([
            'nip' => '198702032012022002',
            'nama' => 'Siti Aminah',
            'gelar' => 'S.T., M.T.',
            'email' => 'siti@classroom.ac.id',
            'password' => 'dosen123',
            'no_telp' => '08234567890',
        ]);

        $d3 = Dosen::create([
            'nip' => '199003052015031003',
            'nama' => 'Ahmad Fauzi',
            'gelar' => 'S.Kom., M.Cs.',
            'email' => 'fauzi@classroom.ac.id',
            'password' => 'dosen123',
            'no_telp' => '08345678901',
        ]);

        $mhsList = [];
        $namaMhs = [
            'Andi Pratama', 'Bima Saputra', 'Citra Dewi', 'Dina Sari',
            'Eko Wahyudi', 'Fani Rahmawati', 'Galih Prabowo', 'Hana Putri',
            'Irfan Maulana', 'Julia Kartika',
        ];

        for ($i = 0; $i < 10; $i++) {
            $npm = '2023' . str_pad($i + 1, 4, '0', STR_PAD_LEFT);
            $mhsList[] = Mahasiswa::create([
                'npm' => $npm,
                'nama' => $namaMhs[$i],
                'email' => strtolower(str_replace(' ', '.', $namaMhs[$i])) . '@student.ac.id',
                'password' => 'mhs12345',
                'no_telp' => '081' . rand(10000000, 99999999),
                'prodi_id' => $i < 5 ? $prodiSI->id : $prodiTI->id,
            ]);
        }

        $k1 = Kelas::create([
            'kode_kelas' => 'A',
            'mata_kuliah_id' => $mk1->id,
            'dosen_nip' => $d1->nip,
            'tahun_ajaran_id' => $taAktif->id,
            'ruangan_id' => $r1->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '10:30',
            'mode' => 'O',
            'kapasitas' => 40,
        ]);

        $k2 = Kelas::create([
            'kode_kelas' => 'B',
            'mata_kuliah_id' => $mk2->id,
            'dosen_nip' => $d2->nip,
            'tahun_ajaran_id' => $taAktif->id,
            'ruangan_id' => $r2->id,
            'hari' => 'Selasa',
            'jam_mulai' => '10:30',
            'jam_selesai' => '13:00',
            'mode' => 'O',
            'kapasitas' => 40,
        ]);

        $k3 = Kelas::create([
            'kode_kelas' => 'A',
            'mata_kuliah_id' => $mk3->id,
            'dosen_nip' => $d3->nip,
            'tahun_ajaran_id' => $taAktif->id,
            'ruangan_id' => $r3->id,
            'hari' => 'Rabu',
            'jam_mulai' => '13:00',
            'jam_selesai' => '15:30',
            'mode' => 'O',
            'kapasitas' => 40,
        ]);

        foreach ($mhsList as $mhs) {
            KelasMahasiswa::create(['kelas_id' => $k1->id, 'mahasiswa_npm' => $mhs->npm]);
            KelasMahasiswa::create(['kelas_id' => $k2->id, 'mahasiswa_npm' => $mhs->npm]);
        }

        for ($i = 0; $i < 7; $i++) {
            KelasMahasiswa::create(['kelas_id' => $k3->id, 'mahasiswa_npm' => $mhsList[$i]->npm]);
        }
    }
}
