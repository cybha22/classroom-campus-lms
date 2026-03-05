<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\KelasMahasiswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Kelas::with(['mataKuliah', 'dosen', 'tahunAjaran', 'ruangan'])
            ->withCount('mahasiswa');

        if ($request->has('tahun_ajaran_id')) {
            $query->where('tahun_ajaran_id', $request->tahun_ajaran_id);
        }

        return response()->json($query->paginate(20));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'kode_kelas' => 'required|string|max:10',
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'dosen_nip' => 'required|exists:dosen,nip',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'ruangan_id' => 'nullable|exists:ruangan,id',
            'hari' => 'required|string|max:10',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'mode' => 'nullable|string|max:1',
            'kapasitas' => 'nullable|integer|min:1',
            'mahasiswa_npm' => 'nullable|array',
            'mahasiswa_npm.*' => 'exists:mahasiswa,npm',
        ]);

        $kelas = Kelas::create($request->only([
            'kode_kelas', 'mata_kuliah_id', 'dosen_nip', 'tahun_ajaran_id',
            'ruangan_id', 'hari', 'jam_mulai', 'jam_selesai', 'mode', 'kapasitas',
        ]));

        if ($request->has('mahasiswa_npm') && !empty($request->mahasiswa_npm)) {
            $insertData = array_map(function ($npm) use ($kelas) {
                return [
                    'kelas_id' => $kelas->id,
                    'mahasiswa_npm' => $npm,
                ];
            }, $request->mahasiswa_npm);
            KelasMahasiswa::insert($insertData);
        }

        return response()->json(['message' => 'Kelas berhasil dibuat', 'data' => $kelas->load(['mataKuliah', 'dosen'])], 201);
    }

    public function show(int $id): JsonResponse
    {
        $kelas = Kelas::with(['mataKuliah', 'dosen', 'tahunAjaran', 'ruangan', 'mahasiswa'])->findOrFail($id);
        return response()->json(['data' => $kelas]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $kelas = Kelas::findOrFail($id);

        $request->validate([
            'kode_kelas' => 'sometimes|string|max:10',
            'mata_kuliah_id' => 'sometimes|exists:mata_kuliah,id',
            'dosen_nip' => 'sometimes|exists:dosen,nip',
            'tahun_ajaran_id' => 'sometimes|exists:tahun_ajaran,id',
            'ruangan_id' => 'nullable|exists:ruangan,id',
            'hari' => 'sometimes|string|max:10',
            'jam_mulai' => 'sometimes|date_format:H:i',
            'jam_selesai' => 'sometimes|date_format:H:i',
            'mode' => 'nullable|string|max:1',
            'kapasitas' => 'nullable|integer|min:1',
        ]);

        $kelas->update($request->only([
            'kode_kelas', 'mata_kuliah_id', 'dosen_nip', 'tahun_ajaran_id',
            'ruangan_id', 'hari', 'jam_mulai', 'jam_selesai', 'mode', 'kapasitas',
        ]));

        return response()->json(['message' => 'Kelas berhasil diperbarui', 'data' => $kelas]);
    }

    public function destroy(int $id): JsonResponse
    {
        Kelas::findOrFail($id)->delete();
        return response()->json(['message' => 'Kelas berhasil dihapus']);
    }
}
