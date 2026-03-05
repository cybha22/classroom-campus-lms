<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Silabus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SilabusController extends Controller
{
    public function index(Request $request, int $kelasId): JsonResponse
    {
        $dosen = $request->user();
        Kelas::where('id', $kelasId)->where('dosen_nip', $dosen->nip)->firstOrFail();

        $silabus = Silabus::where('kelas_id', $kelasId)
            ->with('materi')
            ->orderBy('minggu_ke')
            ->get();

        return response()->json(['data' => $silabus]);
    }

    public function store(Request $request, int $kelasId): JsonResponse
    {
        $dosen = $request->user();
        Kelas::where('id', $kelasId)->where('dosen_nip', $dosen->nip)->firstOrFail();

        $request->validate([
            'minggu_ke' => 'required|integer|min:1|max:16',
            'capaian_pembelajaran' => 'nullable|string',
            'rencana_pembelajaran' => 'nullable|string',
            'mode' => 'nullable|string|max:10',
            'file' => 'nullable|file|mimes:pdf,docx,ppt,pptx,xls,xlsx|max:51200',
        ]);

        $silabus = Silabus::updateOrCreate(
            ['kelas_id' => $kelasId, 'minggu_ke' => $request->minggu_ke],
            [
                'capaian_pembelajaran' => $request->capaian_pembelajaran,
                'rencana_pembelajaran' => $request->rencana_pembelajaran,
                'mode' => $request->mode ?? 'Offline',
            ]
        );

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('materi', 'public');
            \App\Models\Materi::create([
                'silabus_id' => $silabus->id,
                'nama_file' => $file->getClientOriginalName(),
                'file_path' => $path,
            ]);
        }

        $silabus->load('materi');

        return response()->json([
            'message' => 'Silabus berhasil disimpan',
            'data' => $silabus,
        ], 201);
    }
}
