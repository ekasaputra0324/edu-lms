<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Services\LevelService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(): JsonResponse
    {
        return $this->handleTryCatch(function () {
            $user = auth('api')->user();
            $coursesCompleted = Certificate::where('user_id', $user->id)->count();
            $levelData = LevelService::calculateLevel($coursesCompleted);

            $userData = $user->toArray();
            $userData['leveling'] = $levelData;

            return $this->successResponse($userData);
        });
    }

    public function update(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $user = auth('api')->user();

            $request->validate([
                'name' => 'sometimes|string|max:255',
                'number_phone' => 'nullable|string|max:20',
                'address' => 'nullable|string',
                'occupation' => 'nullable|string|max:100',
                'birth_date' => 'nullable|date|before:today',
            ]);

            $user->update($request->only(['name', 'number_phone', 'address', 'occupation', 'birth_date']));

            return $this->successResponse($user->fresh(), 'Profil berhasil diperbarui');
        });
    }

    public function updatePhoto(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $request->validate([
                'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);

            $user = auth('api')->user();

            // Delete old photo if exists
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            $path = $request->file('photo')->store('avatars', 'public');
            $user->update(['photo' => $path]);

            return $this->successResponse($user->fresh(), 'Foto profil berhasil diperbarui');
        });
    }
}
