<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $mahasiswa = $request->user();
        $mahasiswa->load('programStudi');

        $kelasList = $mahasiswa->kelas()
            ->with('mataKuliah')
            ->withCount('pertemuan')
            ->get();

        $kelasIds = $kelasList->pluck('id');

        $totalPertemuan = $kelasList->sum('pertemuan_count');
        $totalHadir = $mahasiswa->presensi()->where('status', 'Hadir')->count();
        $persentaseKehadiran = $totalPertemuan > 0 ? round(($totalHadir / $totalPertemuan) * 100, 1) : 0;

        $totalTugas = \App\Models\Tugas::whereIn('kelas_id', $kelasIds)->count();
        $totalSelesai = $mahasiswa->pengumpulanTugas()->count();
        $persentaseTugas = $totalTugas > 0 ? round(($totalSelesai / $totalTugas) * 100, 1) : 0;

        return response()->json([
            'user' => $mahasiswa,
            'kehadiran_persen' => $persentaseKehadiran,
            'tugas_selesai_persen' => $persentaseTugas,
            'kelas' => $kelasList,
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $mahasiswa = $request->user();

        $request->validate([
            'email' => 'sometimes|email|max:100',
            'no_telp' => 'sometimes|string|max:20',
            'foto' => 'sometimes|image|mimes:jpg,jpeg,png|max:8192',
        ]);

        if ($request->has('email')) {
            $mahasiswa->email = $request->email;
        }

        if ($request->has('no_telp')) {
            $mahasiswa->no_telp = $request->no_telp;
        }

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('profiles', 'public');
            $mahasiswa->foto = $path;
        }

        $mahasiswa->save();

        return response()->json([
            'message' => 'Profil berhasil diperbarui',
            'user' => $mahasiswa,
        ]);
    }
}
