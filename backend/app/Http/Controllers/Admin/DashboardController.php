<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\SiteSetting;
use App\Models\Trek;
use App\Models\TripRequest;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'revenue' => Booking::whereIn('status', ['confirmed', 'completed'])->sum('total_price'),
            'bookings' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'users' => User::where('role', 'user')->count(),
            'treks' => Trek::count(),
            'new_requests' => TripRequest::where('status', 'new')->count(),
            'unread_messages' => ContactMessage::whereNull('read_at')->count(),
        ];

        // Bookings per month for the last 6 months (computed in PHP so it works on MySQL and SQLite).
        $from = now()->startOfMonth()->subMonths(5);
        $rows = Booking::where('created_at', '>=', $from)->get(['created_at', 'total_price']);
        $chart = collect(range(0, 5))->map(function ($i) use ($from, $rows) {
            $month = $from->copy()->addMonths($i);
            $inMonth = $rows->filter(fn ($b) => $b->created_at->isSameMonth($month));

            return ['label' => $month->format('M'), 'count' => $inMonth->count()];
        });

        $byStatus = collect(Booking::STATUSES)->mapWithKeys(fn ($s) => [$s => Booking::where('status', $s)->count()]);

        $topTreks = Booking::selectRaw('trek_name, COUNT(*) as total')
            ->where('status', '!=', 'cancelled')
            ->groupBy('trek_name')->orderByDesc('total')->take(5)->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'chart' => $chart,
            'byStatus' => $byStatus,
            'topTreks' => $topTreks,
            'recentBookings' => Booking::with('user')->latest()->take(6)->get(),
            'recentMessages' => ContactMessage::latest()->take(5)->get(),
            'recentRequests' => TripRequest::latest()->take(5)->get(),
            'siteSettings' => SiteSetting::current()->publicSettings(),
        ]);
    }
}
