<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /** The logged-in user plus a few numbers for the profile page. */
    public function show(Request $request): JsonResponse
    {
        return response()->json($this->withStats($request->user()));
    }

    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'country' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ]);

        $user->update($data);

        return response()->json($this->withStats($user->fresh()));
    }

    public function avatar(Request $request): JsonResponse
    {
        $request->validate(['avatar' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,bmp,tif,tiff,svg,ico,svgz,avif,heic,heif', 'max:4096']]);

        $user = $request->user();
        User::deleteUploadedImage($user->avatar);
        $user->update(['avatar' => $request->file('avatar')->store('avatars', 'public')]);

        return response()->json($this->withStats($user->fresh()));
    }

    public function password(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password:sanctum'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $user = $request->user();
        $user->update(['password' => $request->input('password')]);

        // Sign out other devices, keep this one.
        $user->tokens()->where('id', '!=', $user->currentAccessToken()->id)->delete();

        return response()->json(['message' => 'Password updated.']);
    }

    private function withStats(User $user): array
    {
        $user->loadCount([
            'bookings',
            'bookings as upcoming_bookings_count' => fn ($q) => $q->whereIn('status', ['pending', 'confirmed'])->whereDate('travel_date', '>=', today()),
            'bookings as completed_bookings_count' => fn ($q) => $q->where('status', 'completed'),
            'tripRequests',
        ]);

        return $user->toArray() + [
            'member_since' => $user->created_at?->format('F Y'),
            'is_admin' => $user->isAdmin(),
        ];
    }
}
