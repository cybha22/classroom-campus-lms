<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Mahasiswa::with('programStudi');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('npm', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%");
            });
        }

        return response()->json($query->paginate(20));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'npm' => 'required|string|max:20|unique:mahasiswa,npm',
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:mahasiswa,email',
            'password' => 'required|string|min:8',
            'no_telp' => 'nullable|string|max:20',
            'prodi_id' => 'nullable|exists:program_studi,id',
        ]);

        $mahasiswa = Mahasiswa::create($request->only([
            'npm', 'nama', 'email', 'password', 'no_telp', 'prodi_id',
        ]));

        return response()->json(['message' => 'Mahasiswa berhasil ditambahkan', 'data' => $mahasiswa], 201);
    }

    public function show(string $npm): JsonResponse
    {
        $mahasiswa = Mahasiswa::with('programStudi')->findOrFail($npm);
        return response()->json(['data' => $mahasiswa]);
    }

    public function update(Request $request, string $npm): JsonResponse
    {
        $mahasiswa = Mahasiswa::findOrFail($npm);

        $request->validate([
            'nama' => 'sometimes|string|max:100',
            'email' => "sometimes|email|max:100|unique:mahasiswa,email,{$npm},npm",
            'password' => 'sometimes|string|min:8',
            'no_telp' => 'nullable|string|max:20',
            'prodi_id' => 'nullable|exists:program_studi,id',
        ]);

        $mahasiswa->update($request->only(['nama', 'email', 'password', 'no_telp', 'prodi_id']));

        return response()->json(['message' => 'Mahasiswa berhasil diperbarui', 'data' => $mahasiswa]);
    }

    public function destroy(string $npm): JsonResponse
    {
        $mahasiswa = Mahasiswa::findOrFail($npm);
        $mahasiswa->delete();
        return response()->json(['message' => 'Mahasiswa berhasil dihapus']);
    }
}
