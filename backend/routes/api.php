<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Mahasiswa\DashboardController as MhsDashboard;
use App\Http\Controllers\Mahasiswa\PresensiController as MhsPresensi;
use App\Http\Controllers\Mahasiswa\TugasController as MhsTugas;
use App\Http\Controllers\Mahasiswa\KelasController as MhsKelas;
use App\Http\Controllers\Mahasiswa\ProfilController as MhsProfil;
use App\Http\Controllers\Dosen\DashboardController as DosenDashboard;
use App\Http\Controllers\Dosen\PresensiController as DosenPresensi;
use App\Http\Controllers\Dosen\SilabusController as DosenSilabus;
use App\Http\Controllers\Dosen\MateriController as DosenMateri;
use App\Http\Controllers\Dosen\TugasController as DosenTugas;
use App\Http\Controllers\Dosen\NilaiController as DosenNilai;
use App\Http\Controllers\Dosen\ForumController as DosenForum;
use App\Http\Controllers\Dosen\ProfilController as DosenProfil;
use App\Http\Controllers\Admin\MahasiswaController as AdminMahasiswa;
use App\Http\Controllers\Admin\DosenController as AdminDosen;
use App\Http\Controllers\Admin\MataKuliahController as AdminMataKuliah;
use App\Http\Controllers\Admin\TahunAjaranController as AdminTahunAjaran;
use App\Http\Controllers\Admin\KelasController as AdminKelas;
use App\Http\Controllers\Admin\RuanganController as AdminRuangan;
use App\Http\Controllers\Admin\ProgramStudiController as AdminProgramStudi;
use App\Http\Controllers\Admin\ProfilController as AdminProfil;

Route::prefix('v1')->group(function () {

    Route::prefix('auth')->group(function () {
        Route::post('/login', [LoginController::class, 'login']);
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/logout', [LoginController::class, 'logout']);
            Route::get('/me', [LoginController::class, 'me']);
        });
    });

    Route::middleware(['auth:sanctum', 'role:mahasiswa'])->prefix('mahasiswa')->group(function () {
        Route::get('/dashboard', [MhsDashboard::class, 'index']);
        Route::post('/presensi/{pertemuan_id}', [MhsPresensi::class, 'store']);
        Route::get('/kelas/{kelas_id}', [MhsKelas::class, 'show']);
        Route::get('/kelas/{kelas_id}/forum', [MhsKelas::class, 'forum']);
        Route::post('/kelas/{kelas_id}/forum', [MhsKelas::class, 'postForum']);
        Route::get('/kelas/{kelas_id}/presensi', [MhsPresensi::class, 'riwayat']);
        Route::get('/kelas/{kelas_id}/silabus', [MhsKelas::class, 'silabus']);
        Route::get('/kelas/{kelas_id}/rekap', [MhsKelas::class, 'rekap']);
        Route::get('/kelas/{kelas_id}/mahasiswa', [MhsKelas::class, 'mahasiswaList']);
        Route::get('/tugas', [MhsTugas::class, 'index']);
        Route::post('/tugas/{tugas_id}/submit', [MhsTugas::class, 'submit']);
        Route::get('/profil', [MhsProfil::class, 'show']);
        Route::put('/profil', [MhsProfil::class, 'update']);
    });

    Route::middleware(['auth:sanctum', 'role:dosen'])->prefix('dosen')->group(function () {
        Route::get('/dashboard', [DosenDashboard::class, 'index']);
        Route::get('/kelas/{kelas_id}/pertemuan', [DosenPresensi::class, 'index']);
        Route::post('/kelas/{kelas_id}/pertemuan', [DosenPresensi::class, 'store']);
        Route::put('/pertemuan/{id}/close', [DosenPresensi::class, 'close']);
        Route::get('/kelas/{kelas_id}/silabus', [DosenSilabus::class, 'index']);
        Route::post('/kelas/{kelas_id}/silabus', [DosenSilabus::class, 'store']);
        Route::post('/silabus/{id}/materi', [DosenMateri::class, 'store']);
        Route::get('/kelas/{kelas_id}/tugas', [DosenTugas::class, 'index']);
        Route::post('/kelas/{kelas_id}/tugas', [DosenTugas::class, 'store']);
        Route::put('/tugas/{id}', [DosenTugas::class, 'update']);
        Route::get('/tugas/{id}/submissions', [DosenTugas::class, 'submissions']);
        Route::post('/tugas/{id}/grade', [DosenNilai::class, 'store']);
        Route::get('/kelas/{kelas_id}/forum', [DosenForum::class, 'index']);
        Route::post('/kelas/{kelas_id}/forum', [DosenForum::class, 'store']);
        Route::get('/kelas/{kelas_id}/mahasiswa', function (int $kelas_id) {
            $kelas = \App\Models\Kelas::with(['dosen', 'mahasiswa'])->findOrFail($kelas_id);
            $pertemuanIds = \App\Models\Pertemuan::where('kelas_id', $kelas_id)->pluck('id');
            $totalPertemuan = $pertemuanIds->count();

            $kehadiranMap = collect();
            if ($totalPertemuan > 0 && $pertemuanIds->isNotEmpty()) {
                $kehadiranMap = \App\Models\Presensi::whereIn('pertemuan_id', $pertemuanIds)
                    ->where('status', 'Hadir')
                    ->selectRaw('mahasiswa_npm, COUNT(*) as total_hadir')
                    ->groupBy('mahasiswa_npm')
                    ->pluck('total_hadir', 'mahasiswa_npm');
            }

            $mahasiswaList = $kelas->mahasiswa->map(function ($m) use ($totalPertemuan, $kehadiranMap) {
                $totalHadir = $kehadiranMap->get($m->npm, 0);
                $m->kehadiran_persen = $totalPertemuan > 0 ? round(($totalHadir / $totalPertemuan) * 100, 1) : 0;
                return $m;
            });

            return response()->json(['dosen_pengampu' => $kelas->dosen, 'mahasiswa' => $mahasiswaList]);
        });
        Route::get('/profil', [DosenProfil::class, 'show']);
        Route::put('/profil', [DosenProfil::class, 'update']);
    });

    Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
        Route::apiResource('mahasiswa', AdminMahasiswa::class);
        Route::apiResource('dosen', AdminDosen::class);
        Route::apiResource('mata-kuliah', AdminMataKuliah::class);
        Route::apiResource('tahun-ajaran', AdminTahunAjaran::class);
        Route::apiResource('kelas', AdminKelas::class);
        Route::apiResource('ruangan', AdminRuangan::class);
        Route::apiResource('program-studi', AdminProgramStudi::class);
        Route::get('/profil', [AdminProfil::class, 'show']);
        Route::put('/profil', [AdminProfil::class, 'update']);
    });

    Route::get('/health', function () {
        try {
            \Illuminate\Support\Facades\DB::connection()->getPdo();
            return response()->json([
                'status' => 'ok',
                'database' => 'connected',
                'timestamp' => now()->toISOString(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'database' => 'disconnected',
            ], 500);
        }
    });
});
