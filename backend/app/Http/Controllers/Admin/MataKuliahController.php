<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = MataKuliah::query();
        if ($request->has('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('kode', 'like', '%' . $request->search . '%');
        }
        return response()->json($query->paginate(20));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'kode' => 'required|string|max:20|unique:mata_kuliah,kode',
            'nama' => 'required|string|max:100',
            'sks' => 'required|integer|min:1|max:8',
        ]);
        $mk = MataKuliah::create($request->only(['kode', 'nama', 'sks']));
        return response()->json(['message' => 'Mata kuliah berhasil ditambahkan', 'data' => $mk], 201);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(['data' => MataKuliah::findOrFail($id)]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $mk = MataKuliah::findOrFail($id);
        $request->validate([
            'kode' => "sometimes|string|max:20|unique:mata_kuliah,kode,{$id}",
            'nama' => 'sometimes|string|max:100',
            'sks' => 'sometimes|integer|min:1|max:8',
        ]);
        $mk->update($request->only(['kode', 'nama', 'sks']));
        return response()->json(['message' => 'Mata kuliah berhasil diperbarui', 'data' => $mk]);
    }

    public function destroy(int $id): JsonResponse
    {
        MataKuliah::findOrFail($id)->delete();
        return response()->json(['message' => 'Mata kuliah berhasil dihapus']);
    }
}
