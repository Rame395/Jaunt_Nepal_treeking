<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TripRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TripRequestController extends Controller
{
    public function index(Request $request): View
    {
        $requests = TripRequest::when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.trip-requests.index', compact('requests'));
    }

    public function show(TripRequest $tripRequest): View
    {
        $tripRequest->load('user');

        return view('admin.trip-requests.show', ['req' => $tripRequest]);
    }

    public function update(Request $request, TripRequest $tripRequest): RedirectResponse
    {
        $tripRequest->update($request->validate(['status' => ['required', Rule::in(TripRequest::STATUSES)]]));

        return back()->with('success', 'Status updated.');
    }

    public function destroy(TripRequest $tripRequest): RedirectResponse
    {
        $tripRequest->delete();

        return redirect()->route('admin.trip-requests.index')->with('success', 'Request deleted.');
    }
}
