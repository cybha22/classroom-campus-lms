<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Tugas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index(Request $request, int $kelasId): JsonResponse
    {
        $dosen = $request->user();
        Kelas::where('id', $kelasId)->where('dosen_nip', $dosen->nip)->firstOrFail();

        $tugas = Tugas::where('kelas_id', $kelasId)
            ->orderByDesc('batas_upload')
            ->get();

        return response()->json(['data' => $tugas]);
    }

    public function store(Request $request, int $kelasId): JsonResponse
    {
        $dosen = $request->user();
        Kelas::where('id', $kelasId)->where('dosen_nip', $dosen->nip)->firstOrFail();

        $request->validate([
            'judul' => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'jenis' => 'nullable|string|max:50',
            'batas_upload' => 'required|date',
            'batas_keterlambatan' => 'nullable|date|after:batas_upload',
            'file_pendukung' => 'nullable|file|mimes:pdf,docx,xls,xlsx|max:51200',
        ]);

        $filePath = null;
        if ($request->hasFile('file_pendukung')) {
            $filePath = $request->file('file_pendukung')->store('tugas', 'public');
        }

        $tugas = Tugas::create([
            'kelas_id' => $kelasId,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'jenis' => $request->jenis ?? 'Tugas',
            'batas_upload' => $request->batas_upload,
            'batas_keterlambatan' => $request->batas_keterlambatan,
            'file_pendukung' => $filePath,
        ]);

        return response()->json([
            'message' => 'Tugas berhasil dibuat',
            'data' => $tugas,
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $dosen = $request->user();
        $tugas = Tugas::findOrFail($id);

        Kelas::where('id', $tugas->kelas_id)->where('dosen_nip', $dosen->nip)->firstOrFail();

        $request->validate([
            'judul' => 'sometimes|string|max:200',
            'deskripsi' => 'nullable|string',
            'jenis' => 'nullable|string|max:50',
            'batas_upload' => 'sometimes|date',
            'batas_keterlambatan' => 'nullable|date',
        ]);

        $tugas->update($request->only([
            'judul', 'deskripsi', 'jenis', 'batas_upload', 'batas_keterlambatan',
        ]));

        return response()->json([
            'message' => 'Tugas berhasil diperbarui',
            'data' => $tugas,
        ]);
    }

    public function submissions(Request $request, int $id): JsonResponse
    {
        $dosen = $request->user();
        $tugas = Tugas::findOrFail($id);

        Kelas::where('id', $tugas->kelas_id)->where('dosen_nip', $dosen->nip)->firstOrFail();

        $submissions = $tugas->pengumpulan()->with('mahasiswa')->get();

        return response()->json(['data' => $submissions]);
    }
}
