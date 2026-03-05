<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\ForumPost;
use App\Models\Kelas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ForumController extends Controller
{
    public function index(Request $request, int $kelasId): JsonResponse
    {
        $dosen = $request->user();
        Kelas::where('id', $kelasId)->where('dosen_nip', $dosen->nip)->firstOrFail();

        $posts = ForumPost::where('kelas_id', $kelasId)
            ->orderByDesc('created_at')
            ->paginate(15);

        $collection = $posts->getCollection();

        $dosenIds = $collection->where('user_type', 'dosen')->pluck('user_id')->unique()->values();
        $mhsIds = $collection->where('user_type', 'mahasiswa')->pluck('user_id')->unique()->values();

        $dosenMap = $dosenIds->isNotEmpty()
            ? \App\Models\Dosen::whereIn('nip', $dosenIds)->get()->keyBy('nip')
            : collect();

        $mhsMap = $mhsIds->isNotEmpty()
            ? \App\Models\Mahasiswa::whereIn('npm', $mhsIds)->get()->keyBy('npm')
            : collect();

        $collection->transform(function ($post) use ($dosenMap, $mhsMap) {
            if ($post->user_type === 'dosen') {
                $user = $dosenMap->get($post->user_id);
                $post->author_nama = $user ? ($user->gelar ? $user->nama . ', ' . $user->gelar : $user->nama) : $post->user_id;
            } else {
                $user = $mhsMap->get($post->user_id);
                $post->author_nama = $user ? $user->nama : $post->user_id;
            }
            return $post;
        });

        return response()->json($posts);
    }

    public function store(Request $request, int $kelasId): JsonResponse
    {
        $dosen = $request->user();
        Kelas::where('id', $kelasId)->where('dosen_nip', $dosen->nip)->firstOrFail();

        $request->validate([
            'konten' => 'required|string|max:5000',
        ]);

        $post = ForumPost::create([
            'kelas_id' => $kelasId,
            'user_id' => $dosen->nip,
            'user_type' => 'dosen',
            'konten' => $request->konten,
            'created_at' => now(),
        ]);

        return response()->json([
            'message' => 'Berhasil posting di forum',
            'data' => $post,
        ], 201);
    }
}
