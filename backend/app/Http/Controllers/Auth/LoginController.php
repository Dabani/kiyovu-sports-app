<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use App\Services\PermissionService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function __construct(private readonly PermissionService $permissionService)
    {
    }

    public function login(LoginRequest $request)
    {
        $identifier = trim($request->input('identifier'));
        $user = User::findForLogin($identifier);

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            throw ValidationException::withMessages([
                'identifier' => __('These credentials do not match our records.'),
            ]);
        }

        $user->loadMissing('accountStatus');
        if (! $user->accountStatus?->allows_login) {
            throw ValidationException::withMessages([
                'identifier' => __('This account is not active. Please contact the administrator.'),
            ]);
        }

        $token = $user->createToken(
            name: 'spa-'.now()->timestamp,
            abilities: $this->permissionService->effectivePermissionCodes($user)
        )->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'full_name' => $user->full_name,
                'phone' => $user->phone,
                'email' => $user->email,
                'base_role' => $user->baseRole?->code,
                'permissions' => $this->permissionService->effectivePermissionCodes($user),
                'preferred_language' => $user->preferredLanguage?->code ?? 'en',
            ],
        ]);
    }

    public function logout()
    {
        request()->user()?->currentAccessToken()?->delete();

        return response()->json(['message' => 'Logged out.']);
    }

    public function me()
    {
        $user = request()->user();

        return response()->json([
            'id' => $user->id,
            'full_name' => $user->full_name,
            'phone' => $user->phone,
            'email' => $user->email,
            'base_role' => $user->baseRole?->code,
            'permissions' => $this->permissionService->effectivePermissionCodes($user),
        ]);
    }
}
