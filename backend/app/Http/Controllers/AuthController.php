<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Handle login request.
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Your account has been deactivated.'],
            ]);
        }

        // Update last login
        $user->update(['last_login_at' => now()]);

        // Create token with expiration (24 hours)
        $tokenName = 'auth-token';
        $expirationHours = (int) config('sanctum.expiration', 24);
        $expiresAt = now()->addHours($expirationHours);

        $token = $user->createToken($tokenName, ['*'], $expiresAt)->plainTextToken;

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->full_name,
                'email' => $user->email,
                'institution_id' => $user->institution_id,
                'institution' => $user->institution,
                'roles' => $user->roles->pluck('name'),
                'permissions' => $user->getAllPermissions()->pluck('name'),
                'modules' => $this->getUserModules($user),
            ],
            'token' => $token,
            'expires_at' => $expiresAt->toIso8601String(),
        ]);
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully.'
        ]);
    }

    /**
     * Get authenticated user.
     */
    public function user(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->full_name,
                'email' => $user->email,
                'institution_id' => $user->institution_id,
                'institution' => $user->institution,
                'roles' => $user->roles->pluck('name'),
                'permissions' => $user->getAllPermissions()->pluck('name'),
                'modules' => $this->getUserModules($user),
            ],
        ]);
    }

    /**
     * Get user's accessible modules.
     */
    private function getUserModules(User $user): array
    {
        // Get modules from direct assignment
        $directModules = $user->modules()->where('is_active', true)->get();

        // Get modules from roles
        $roleModules = $user->roles()
            ->with(['modules' => function ($query) {
                $query->where('is_active', true);
            }])
            ->get()
            ->pluck('modules')
            ->flatten()
            ->unique('id');

        // Merge and format
        $allModules = $directModules->merge($roleModules)->unique('id');

        return $allModules->map(function ($module) {
            return [
                'id' => $module->id,
                'name' => $module->name,
                'slug' => $module->slug,
                'icon' => $module->icon,
                'color' => $module->color,
                'description' => $module->description,
            ];
        })->sortBy('order')->values()->toArray();
    }
}

