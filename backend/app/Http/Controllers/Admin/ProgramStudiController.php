<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramStudi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProgramStudiController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => ProgramStudi::orderBy('nama')->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'kode' => 'required|string|max:20|unique:program_studi,kode',
            'nama' => 'required|string|max:100',
        ]);
        $prodi = ProgramStudi::create($request->only(['kode', 'nama']));
        return response()->json(['message' => 'Program studi berhasil ditambahkan', 'data' => $prodi], 201);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(['data' => ProgramStudi::findOrFail($id)]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $prodi = ProgramStudi::findOrFail($id);
        $request->validate([
            'kode' => "sometimes|string|max:20|unique:program_studi,kode,{$id}",
            'nama' => 'sometimes|string|max:100',
        ]);
        $prodi->update($request->only(['kode', 'nama']));
        return response()->json(['message' => 'Program studi berhasil diperbarui', 'data' => $prodi]);
    }

    public function destroy(int $id): JsonResponse
    {
        ProgramStudi::findOrFail($id)->delete();
        return response()->json(['message' => 'Program studi berhasil dihapus']);
    }
}
