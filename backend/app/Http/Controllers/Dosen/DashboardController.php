<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $dosen = $request->user();

        $kelasList = $dosen->kelas()
            ->with(['mataKuliah', 'ruangan', 'tahunAjaran'])
            ->withCount('mahasiswa')
            ->get();

        return response()->json([
            'dosen' => $dosen,
            'kelas' => $kelasList,
        ]);
    }
}
