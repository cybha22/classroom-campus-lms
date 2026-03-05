<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ruangan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => Ruangan::orderBy('kode')->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'kode' => 'required|string|max:20|unique:ruangan,kode',
            'gedung' => 'required|string|max:50',
        ]);
        $ruangan = Ruangan::create($request->only(['kode', 'gedung']));
        return response()->json(['message' => 'Ruangan berhasil ditambahkan', 'data' => $ruangan], 201);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(['data' => Ruangan::findOrFail($id)]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $ruangan = Ruangan::findOrFail($id);
        $request->validate([
            'kode' => "sometimes|string|max:20|unique:ruangan,kode,{$id}",
            'gedung' => 'sometimes|string|max:50',
        ]);
        $ruangan->update($request->only(['kode', 'gedung']));
        return response()->json(['message' => 'Ruangan berhasil diperbarui', 'data' => $ruangan]);
    }

    public function destroy(int $id): JsonResponse
    {
        Ruangan::findOrFail($id)->delete();
        return response()->json(['message' => 'Ruangan berhasil dihapus']);
    }
}
