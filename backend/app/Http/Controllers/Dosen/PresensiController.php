<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Pertemuan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    public function index(Request $request, int $kelasId): JsonResponse
    {
        $dosen = $request->user();
        $kelas = Kelas::where('id', $kelasId)->where('dosen_nip', $dosen->nip)->firstOrFail();
        $jumlahMinggu = $kelas->jumlah_minggu ?? 16;

        $pertemuan = Pertemuan::where('kelas_id', $kelasId)
            ->orderBy('minggu_ke')
            ->get()
            ->keyBy('minggu_ke');

        $weeks = [];
        for ($i = 1; $i <= $jumlahMinggu; $i++) {
            $p = $pertemuan->get($i);
            $isOpen = $p?->is_open ?? false;

            if ($p && $isOpen && $p->batas_presensi && now()->gt($p->batas_presensi)) {
                $p->update(['is_open' => false]);
                $isOpen = false;
            }

            $weeks[] = [
                'minggu_ke' => $i,
                'id' => $p?->id,
                'tanggal' => $p?->tanggal,
                'is_open' => $isOpen,
                'batas_presensi' => $p?->batas_presensi,
                'has_session' => $p !== null,
            ];
        }

        return response()->json([
            'data' => $weeks,
            'jumlah_minggu' => $jumlahMinggu,
        ]);
    }

    public function store(Request $request, int $kelasId): JsonResponse
    {
        $dosen = $request->user();
        $kelas = Kelas::where('id', $kelasId)->where('dosen_nip', $dosen->nip)->firstOrFail();
        $jumlahMinggu = $kelas->jumlah_minggu ?? 16;

        $request->validate([
            'minggu_ke' => 'required|integer|min:1|max:' . $jumlahMinggu,
            'tanggal' => 'required|date',
            'batas_presensi' => 'nullable|date',
        ]);

        $pertemuan = Pertemuan::create([
            'kelas_id' => $kelasId,
            'minggu_ke' => $request->minggu_ke,
            'tanggal' => $request->tanggal,
            'batas_presensi' => $request->batas_presensi,
            'is_open' => true,
        ]);

        return response()->json([
            'message' => 'Sesi presensi berhasil dibuka',
            'data' => $pertemuan,
        ], 201);
    }

    public function close(Request $request, int $id): JsonResponse
    {
        $dosen = $request->user();
        $pertemuan = Pertemuan::findOrFail($id);

        $kelas = Kelas::where('id', $pertemuan->kelas_id)->where('dosen_nip', $dosen->nip)->firstOrFail();

        $pertemuan->update(['is_open' => false]);

        return response()->json([
            'message' => 'Sesi presensi berhasil ditutup',
            'data' => $pertemuan,
        ]);
    }
}
