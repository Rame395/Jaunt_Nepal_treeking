<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Trek;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $bookings = $request->user()->bookings()
            ->with('trek:id,slug,image,region')
            ->latest()
            ->get()
            ->map(fn (Booking $b) => $b->toArray() + ['can_cancel' => $b->canBeCancelled()]);

        return response()->json($bookings);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'trek_slug' => ['required', 'string', 'exists:treks,slug'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'travel_date' => ['required', 'date', 'after:today'],
            'travelers' => ['required', 'integer', 'min:1', 'max:30'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $trek = Trek::active()->where('slug', $data['trek_slug'])->firstOrFail();
        $user = Auth::guard('sanctum')->user();

        $booking = Booking::create([
            'user_id' => $user?->id,
            'contact_name' => trim($data['name']),
            'contact_email' => trim($data['email']),
            'contact_phone' => trim($data['phone']),
            'trek_id' => $trek->id,
            'trek_name' => $trek->name,
            'travel_date' => $data['travel_date'],
            'travelers' => $data['travelers'],
            'price_per_person' => $trek->price,
            'total_price' => $trek->price * $data['travelers'],
            'notes' => $data['notes'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json([
            'reference' => $booking->reference,
            'status' => $booking->status,
            'trek_name' => $booking->trek_name,
            'travel_date' => $booking->travel_date->format('Y-m-d'),
            'travelers' => $booking->travelers,
        ], 201);
    }

    public function cancel(Request $request, Booking $booking): JsonResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 404);

        if (! $booking->canBeCancelled()) {
            return response()->json(['message' => 'Only pending bookings can be cancelled. Please contact us.'], 422);
        }

        $booking->update(['status' => 'cancelled']);

        return response()->json($booking->toArray() + ['can_cancel' => false]);
    }
}
