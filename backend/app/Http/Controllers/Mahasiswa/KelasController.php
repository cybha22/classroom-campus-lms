<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\ForumPost;
use App\Models\Nilai;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function show(Request $request, int $kelasId): JsonResponse
    {
        $mahasiswa = $request->user();

        $isMember = $mahasiswa->kelas()->where('kelas.id', $kelasId)->exists();
        if (!$isMember) {
            return response()->json(['message' => 'Anda bukan anggota kelas ini'], 403);
        }

        $kelas = Kelas::with(['mataKuliah', 'dosen', 'ruangan', 'tahunAjaran'])
            ->findOrFail($kelasId);

        return response()->json(['data' => $kelas]);
    }

    public function forum(Request $request, int $kelasId): JsonResponse
    {
        if (!$request->user()->kelas()->where('kelas.id', $kelasId)->exists()) {
            return response()->json(['message' => 'Anda bukan anggota kelas ini'], 403);
        }

        $posts = ForumPost::where('kelas_id', $kelasId)
            ->orderByDesc('created_at')
            ->paginate(15);

        return response()->json($posts);
    }

    public function postForum(Request $request, int $kelasId): JsonResponse
    {
        $mahasiswa = $request->user();

        $isMember = $mahasiswa->kelas()->where('kelas.id', $kelasId)->exists();
        if (!$isMember) {
            return response()->json(['message' => 'Anda bukan anggota kelas ini'], 403);
        }

        $request->validate([
            'konten' => 'required|string|max:5000',
        ]);

        $post = ForumPost::create([
            'kelas_id' => $kelasId,
            'user_id' => $mahasiswa->npm,
            'user_type' => 'mahasiswa',
            'konten' => $request->konten,
            'created_at' => now(),
        ]);

        return response()->json([
            'message' => 'Berhasil posting di forum',
            'data' => $post,
        ], 201);
    }

    public function silabus(Request $request, int $kelasId): JsonResponse
    {
        if (!$request->user()->kelas()->where('kelas.id', $kelasId)->exists()) {
            return response()->json(['message' => 'Anda bukan anggota kelas ini'], 403);
        }

        $kelas = Kelas::findOrFail($kelasId);

        $silabus = $kelas->silabus()
            ->with('materi')
            ->orderBy('minggu_ke')
            ->get();

        return response()->json(['data' => $silabus]);
    }

    public function rekap(Request $request, int $kelasId): JsonResponse
    {
        $mahasiswa = $request->user();

        $nilai = Nilai::whereHas('tugas', function ($q) use ($kelasId) {
            $q->where('kelas_id', $kelasId);
        })
            ->where('mahasiswa_npm', $mahasiswa->npm)
            ->with('tugas')
            ->paginate(10);

        return response()->json($nilai);
    }

    public function mahasiswaList(Request $request, int $kelasId): JsonResponse
    {
        if (!$request->user()->kelas()->where('kelas.id', $kelasId)->exists()) {
            return response()->json(['message' => 'Anda bukan anggota kelas ini'], 403);
        }

        $kelas = Kelas::with(['dosen', 'mahasiswa'])->findOrFail($kelasId);
        $pertemuanIds = \App\Models\Pertemuan::where('kelas_id', $kelasId)->pluck('id');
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

        return response()->json([
            'dosen_pengampu' => $kelas->dosen,
            'mahasiswa' => $mahasiswaList,
        ]);
    }
}
