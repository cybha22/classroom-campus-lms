<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\Pertemuan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $mahasiswa = $request->user();
        $tahunAjaranId = $request->query('tahun_ajaran_id');

        if (!$tahunAjaranId) {
            $tahunAjaran = TahunAjaran::where('is_aktif', true)->first();
            $tahunAjaranId = $tahunAjaran?->id;
        }

        $kelasList = $mahasiswa->kelas()
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->with(['mataKuliah', 'dosen', 'ruangan', 'tahunAjaran'])
            ->get();

        $today = now()->toDateString();
        $presensiHariIni = Pertemuan::whereIn('kelas_id', $kelasList->pluck('id'))
            ->where('tanggal', $today)
            ->where('is_open', true)
            ->whereDoesntHave('presensi', function ($query) use ($mahasiswa) {
                $query->where('mahasiswa_npm', $mahasiswa->npm);
            })
            ->with('kelas.mataKuliah')
            ->get();

        $tahunAjaranList = TahunAjaran::orderByDesc('id')->get();

        return response()->json([
            'jumlah_mata_kuliah' => $kelasList->count(),
            'presensi_hari_ini' => $presensiHariIni,
            'kelas' => $kelasList,
            'tahun_ajaran_list' => $tahunAjaranList,
            'tahun_ajaran_aktif' => $tahunAjaranId,
        ]);
    }
}
