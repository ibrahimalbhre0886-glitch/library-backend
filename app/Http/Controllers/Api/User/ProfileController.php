<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\AvatarUploadRequest;
use App\Http\Requests\User\ChangeLanguageRequest;
use App\Http\Requests\User\ChangePasswordRequest;
use App\Http\Requests\User\ProfileUpdateRequest;
use App\Http\Resources\User\ProfileResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(Request $request): ProfileResource
    {
        return new ProfileResource($request->user());
    }

    public function update(ProfileUpdateRequest $request): ProfileResource
    {
        $user = $request->user();
        $user->update($request->validated());

        return new ProfileResource($user->fresh());
    }

    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $request->user()->update([
            'password' => $request->validated('password'),
        ]);

        return response()->json([
            'message' => 'Password changed successfully.',
        ]);
    }

    public function changeLanguage(ChangeLanguageRequest $request): ProfileResource
    {
        $user = $request->user();
        $user->update([
            'preferred_language' => $request->validated('preferred_language'),
        ]);

        return new ProfileResource($user->fresh());
    }

    public function uploadAvatar(AvatarUploadRequest $request): ProfileResource
    {
        $user = $request->user();

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $path = $request->file('avatar')->store('avatars', 'public');

        $user->update(['avatar' => $path]);

        return new ProfileResource($user->fresh());
    }
}