<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => TahunAjaran::orderByDesc('id')->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nama' => 'required|string|max:20',
            'semester' => 'required|in:Gasal,Genap',
            'is_aktif' => 'boolean',
        ]);

        if ($request->is_aktif) {
            TahunAjaran::where('is_aktif', true)->update(['is_aktif' => false]);
        }

        $ta = TahunAjaran::create($request->only(['nama', 'semester', 'is_aktif']));
        return response()->json(['message' => 'Tahun ajaran berhasil ditambahkan', 'data' => $ta], 201);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(['data' => TahunAjaran::findOrFail($id)]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $ta = TahunAjaran::findOrFail($id);
        $request->validate([
            'nama' => 'sometimes|string|max:20',
            'semester' => 'sometimes|in:Gasal,Genap',
            'is_aktif' => 'boolean',
        ]);

        if ($request->is_aktif) {
            TahunAjaran::where('is_aktif', true)->where('id', '!=', $id)->update(['is_aktif' => false]);
        }

        $ta->update($request->only(['nama', 'semester', 'is_aktif']));
        return response()->json(['message' => 'Tahun ajaran berhasil diperbarui', 'data' => $ta]);
    }

    public function destroy(int $id): JsonResponse
    {
        TahunAjaran::findOrFail($id)->delete();
        return response()->json(['message' => 'Tahun ajaran berhasil dihapus']);
    }
}
