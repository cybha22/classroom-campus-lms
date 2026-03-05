<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Models\Pertemuan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    public function store(Request $request, int $pertemuanId): JsonResponse
    {
        $mahasiswa = $request->user();

        $pertemuan = Pertemuan::findOrFail($pertemuanId);

        if (!$pertemuan->is_open) {
            return response()->json(['message' => 'Sesi presensi sudah ditutup'], 422);
        }

        if ($pertemuan->batas_presensi && now()->gt($pertemuan->batas_presensi)) {
            return response()->json(['message' => 'Batas waktu presensi sudah lewat'], 422);
        }

        $exists = Presensi::where('pertemuan_id', $pertemuanId)
            ->where('mahasiswa_npm', $mahasiswa->npm)
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Anda sudah melakukan presensi'], 422);
        }

        $isMember = $mahasiswa->kelas()->where('kelas.id', $pertemuan->kelas_id)->exists();
        if (!$isMember) {
            return response()->json(['message' => 'Anda bukan anggota kelas ini'], 403);
        }

        $presensi = Presensi::create([
            'pertemuan_id' => $pertemuanId,
            'mahasiswa_npm' => $mahasiswa->npm,
            'status' => 'Hadir',
            'waktu_presensi' => now(),
        ]);

        return response()->json([
            'message' => 'Presensi berhasil dicatat',
            'data' => $presensi,
        ], 201);
    }

    public function riwayat(Request $request, int $kelasId): JsonResponse
    {
        $mahasiswa = $request->user();

        $kelas = \App\Models\Kelas::findOrFail($kelasId);
        $jumlahMinggu = $kelas->jumlah_minggu ?? 16;

        $pertemuan = Pertemuan::where('kelas_id', $kelasId)
            ->orderBy('minggu_ke')
            ->get()
            ->keyBy('minggu_ke');

        $presensiMap = Presensi::where('mahasiswa_npm', $mahasiswa->npm)
            ->whereIn('pertemuan_id', $pertemuan->pluck('id'))
            ->get()
            ->keyBy('pertemuan_id');

        $riwayat = [];
        for ($i = 1; $i <= $jumlahMinggu; $i++) {
            $p = $pertemuan->get($i);
            if ($p) {
                $isOpen = $p->is_open;

                if ($isOpen && $p->batas_presensi && now()->gt($p->batas_presensi)) {
                    $p->update(['is_open' => false]);
                    $isOpen = false;
                }

                $pres = $presensiMap->get($p->id);
                $riwayat[] = [
                    'minggu_ke' => $i,
                    'tanggal' => $p->tanggal,
                    'is_open' => $isOpen,
                    'pertemuan_id' => $p->id,
                    'status' => $pres ? $pres->status : ($isOpen ? 'Belum' : 'Closed'),
                    'waktu_presensi' => $pres?->waktu_presensi,
                ];
            } else {
                $riwayat[] = [
                    'minggu_ke' => $i,
                    'tanggal' => null,
                    'is_open' => false,
                    'pertemuan_id' => null,
                    'status' => null,
                    'waktu_presensi' => null,
                ];
            }
        }

        return response()->json([
            'data' => $riwayat,
            'jumlah_minggu' => $jumlahMinggu,
        ]);
    }
}
