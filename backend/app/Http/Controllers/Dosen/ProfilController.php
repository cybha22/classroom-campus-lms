<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $dosen = $request->user();

        return response()->json(['user' => $dosen]);
    }

    public function update(Request $request): JsonResponse
    {
        $dosen = $request->user();

        $request->validate([
            'email' => 'sometimes|email|max:100',
            'no_telp' => 'sometimes|string|max:20',
            'foto' => 'sometimes|image|mimes:jpg,jpeg,png|max:8192',
        ]);

        if ($request->has('email')) {
            $dosen->email = $request->email;
        }

        if ($request->has('no_telp')) {
            $dosen->no_telp = $request->no_telp;
        }

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('profiles', 'public');
            $dosen->foto = $path;
        }

        $dosen->save();

        return response()->json([
            'message' => 'Profil berhasil diperbarui',
            'user' => $dosen,
        ]);
    }
}
