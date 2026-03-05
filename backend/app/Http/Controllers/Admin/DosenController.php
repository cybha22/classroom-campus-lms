<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Dosen::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nip', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%");
            });
        }

        return response()->json($query->paginate(20));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nip' => 'required|string|max:20|unique:dosen,nip',
            'nama' => 'required|string|max:100',
            'gelar' => 'nullable|string|max:50',
            'email' => 'required|email|max:100|unique:dosen,email',
            'password' => 'required|string|min:8',
            'no_telp' => 'nullable|string|max:20',
        ]);

        $dosen = Dosen::create($request->only([
            'nip', 'nama', 'gelar', 'email', 'password', 'no_telp',
        ]));

        return response()->json(['message' => 'Dosen berhasil ditambahkan', 'data' => $dosen], 201);
    }

    public function show(string $nip): JsonResponse
    {
        $dosen = Dosen::findOrFail($nip);
        return response()->json(['data' => $dosen]);
    }

    public function update(Request $request, string $nip): JsonResponse
    {
        $dosen = Dosen::findOrFail($nip);

        $request->validate([
            'nama' => 'sometimes|string|max:100',
            'gelar' => 'nullable|string|max:50',
            'email' => "sometimes|email|max:100|unique:dosen,email,{$nip},nip",
            'password' => 'sometimes|string|min:8',
            'no_telp' => 'nullable|string|max:20',
        ]);

        $dosen->update($request->only(['nama', 'gelar', 'email', 'password', 'no_telp']));

        return response()->json(['message' => 'Dosen berhasil diperbarui', 'data' => $dosen]);
    }

    public function destroy(string $nip): JsonResponse
    {
        $dosen = Dosen::findOrFail($nip);
        $dosen->delete();
        return response()->json(['message' => 'Dosen berhasil dihapus']);
    }
}
