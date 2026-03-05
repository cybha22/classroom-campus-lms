<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\AuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
            'role' => 'required|in:mahasiswa,dosen,admin',
        ]);

        $role = $request->role;
        $identifier = $request->identifier;
        $password = $request->password;

        $user = null;
        $guard = null;

        switch ($role) {
            case 'mahasiswa':
                $user = Mahasiswa::where('npm', $identifier)->first();
                $guard = 'mahasiswa';
                break;
            case 'dosen':
                $user = Dosen::where('nip', $identifier)->first();
                $guard = 'dosen';
                break;
            case 'admin':
                $user = Admin::where('email', $identifier)->first();
                $guard = 'admin';
                break;
        }

        if (!$user || !Hash::check($password, $user->password)) {
            AuditLog::create([
                'user_id' => $identifier,
                'user_type' => $role,
                'action' => 'login_failed',
                'table_name' => $role,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            throw ValidationException::withMessages([
                'identifier' => ['Kredensial yang diberikan tidak valid.'],
            ]);
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        AuditLog::create([
            'user_id' => $this->getUserId($user, $role),
            'user_type' => $role,
            'action' => 'login',
            'table_name' => $role,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'token' => $token,
            'user' => $user,
            'role' => $role,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        $role = $this->detectRole($user);

        $user->currentAccessToken()->delete();

        AuditLog::create([
            'user_id' => $this->getUserId($user, $role),
            'user_type' => $role,
            'action' => 'logout',
            'table_name' => $role,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json(['message' => 'Berhasil logout']);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        $role = $this->detectRole($user);

        return response()->json([
            'user' => $user,
            'role' => $role,
        ]);
    }

    private function detectRole($user): string
    {
        return match (true) {
            $user instanceof Mahasiswa => 'mahasiswa',
            $user instanceof Dosen => 'dosen',
            $user instanceof Admin => 'admin',
            default => 'unknown',
        };
    }

    private function getUserId($user, string $role): string
    {
        return match ($role) {
            'mahasiswa' => $user->npm,
            'dosen' => $user->nip,
            'admin' => (string) $user->id,
            default => '',
        };
    }
}
