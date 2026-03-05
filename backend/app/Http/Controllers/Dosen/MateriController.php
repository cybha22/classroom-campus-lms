<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\Silabus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MateriController extends Controller
{
    public function store(Request $request, int $silabusId): JsonResponse
    {
        $dosen = $request->user();
        $silabus = Silabus::findOrFail($silabusId);

        $kelas = $silabus->kelas;
        if ($kelas->dosen_nip !== $dosen->nip) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $request->validate([
            'file' => 'required|file|mimes:pdf,docx,ppt,pptx,xls,xlsx|max:51200',
        ]);

        $file = $request->file('file');
        $path = $file->store('materi', 'public');

        $materi = Materi::create([
            'silabus_id' => $silabusId,
            'nama_file' => $file->getClientOriginalName(),
            'file_path' => $path,
        ]);

        return response()->json([
            'message' => 'Materi berhasil diunggah',
            'data' => $materi,
        ], 201);
    }
}
