<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $mahasiswa = $request->user();
        $kelasIds = $mahasiswa->kelas()->pluck('kelas.id');

        $query = Tugas::whereIn('kelas_id', $kelasIds)
            ->with(['kelas.mataKuliah']);

        if ($request->has('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        if ($request->has('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $tugas = $query->orderByDesc('batas_upload')->paginate(10);

        $tugasIds = $tugas->pluck('id');
        $submitted = PengumpulanTugas::where('mahasiswa_npm', $mahasiswa->npm)
            ->whereIn('tugas_id', $tugasIds)
            ->get()
            ->keyBy('tugas_id');

        $tugas->getCollection()->transform(function ($t) use ($submitted) {
            $t->submission = $submitted->get($t->id);
            return $t;
        });

        return response()->json($tugas);
    }

    public function submit(Request $request, int $tugasId): JsonResponse
    {
        $mahasiswa = $request->user();

        $tugas = Tugas::findOrFail($tugasId);

        $isMember = $mahasiswa->kelas()->where('kelas.id', $tugas->kelas_id)->exists();
        if (!$isMember) {
            return response()->json(['message' => 'Anda bukan anggota kelas ini'], 403);
        }

        $request->validate([
            'file' => 'required|file|mimes:pdf,docx|max:25600',
        ]);

        $status = 'Tepat Waktu';
        if (now()->gt($tugas->batas_upload)) {
            if ($tugas->batas_keterlambatan && now()->gt($tugas->batas_keterlambatan)) {
                return response()->json(['message' => 'Batas keterlambatan sudah lewat'], 422);
            }
            $status = 'Terlambat';
        }

        $path = $request->file('file')->store('submissions', 'public');

        $pengumpulan = PengumpulanTugas::updateOrCreate(
            [
                'tugas_id' => $tugasId,
                'mahasiswa_npm' => $mahasiswa->npm,
            ],
            [
                'file_path' => $path,
                'waktu_kirim' => now(),
                'status' => $status,
            ]
        );

        return response()->json([
            'message' => 'Tugas berhasil dikumpulkan',
            'data' => $pengumpulan,
        ], 201);
    }
}
