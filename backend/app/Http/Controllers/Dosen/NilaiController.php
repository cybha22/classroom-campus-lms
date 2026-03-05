<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Nilai;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function store(Request $request, int $tugasId): JsonResponse
    {
        $dosen = $request->user();

        $request->validate([
            'grades' => 'required|array',
            'grades.*.mahasiswa_npm' => 'required|string|max:20',
            'grades.*.nilai' => 'required|numeric|min:0|max:100',
            'grades.*.jenis' => 'nullable|string|max:50',
        ]);

        $tugas = \App\Models\Tugas::findOrFail($tugasId);
        Kelas::where('id', $tugas->kelas_id)->where('dosen_nip', $dosen->nip)->firstOrFail();

        $upsertData = [];
        foreach ($request->grades as $grade) {
            $upsertData[] = [
                'tugas_id' => $tugasId,
                'mahasiswa_npm' => $grade['mahasiswa_npm'],
                'nilai' => $grade['nilai'],
                'jenis' => $grade['jenis'] ?? $tugas->jenis,
            ];
        }

        Nilai::upsert($upsertData, ['tugas_id', 'mahasiswa_npm'], ['nilai', 'jenis']);

        $results = Nilai::where('tugas_id', $tugasId)
            ->whereIn('mahasiswa_npm', collect($request->grades)->pluck('mahasiswa_npm'))
            ->get();

        return response()->json([
            'message' => 'Nilai berhasil disimpan',
            'data' => $results,
        ]);
    }
}
