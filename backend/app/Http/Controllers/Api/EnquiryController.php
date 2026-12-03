<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\TripRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Contact and "Customize your trip" forms. Work for guests and logged-in users. */
class EnquiryController extends Controller
{
    public function contact(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $msg = ContactMessage::create($data + ['user_id' => $request->user('sanctum')?->id]);

        return response()->json(['message' => 'Message received.', 'id' => $msg->id], 201);
    }

    public function tripRequest(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'destination' => ['required', 'string', 'max:100'],
            'duration' => ['required', 'string', 'max:50'],
            'travelers' => ['required', 'integer', 'min:1', 'max:30'],
            'month' => ['nullable', 'date_format:Y-m'], // from <input type="month">, e.g. 2027-03
            'budget' => ['nullable', 'string', 'max:50'],
            'interests' => ['nullable', 'array'],
            'interests.*' => ['string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $trip = TripRequest::create($data + ['user_id' => $request->user('sanctum')?->id]);

        return response()->json(['message' => 'Request received.', 'id' => $trip->id], 201);
    }

    /** Trip requests the logged-in user has sent. */
    public function myTripRequests(Request $request): JsonResponse
    {
        return response()->json($request->user()->tripRequests()->latest()->get());
    }
}
