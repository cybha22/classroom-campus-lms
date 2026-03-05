<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        return response()->json(['user' => $request->user()]);
    }

    public function update(Request $request): JsonResponse
    {
        $admin = $request->user();

        $request->validate([
            'nama' => 'sometimes|string|max:100',
            'email' => "sometimes|email|max:100|unique:admin,email,{$admin->id}",
            'password' => 'sometimes|string|min:8',
        ]);

        if ($request->has('nama')) $admin->nama = $request->nama;
        if ($request->has('email')) $admin->email = $request->email;
        if ($request->has('password')) $admin->password = $request->password;

        $admin->save();

        return response()->json(['message' => 'Profil admin berhasil diperbarui', 'user' => $admin]);
    }
}
