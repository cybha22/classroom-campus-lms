<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $userRole = $this->getUserRole($user);

        if (!in_array($userRole, $roles)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return $next($request);
    }

    private function getUserRole($user): string
    {
        return match (true) {
            $user instanceof \App\Models\Mahasiswa => 'mahasiswa',
            $user instanceof \App\Models\Dosen => 'dosen',
            $user instanceof \App\Models\Admin => 'admin',
            default => 'unknown',
        };
    }
}
