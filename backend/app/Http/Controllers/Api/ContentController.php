<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\Guide;
use App\Models\Post;
use App\Models\Region;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\Tour;
use App\Models\Trek;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Public, read-only content used by the React pages. */
class ContentController extends Controller
{
    public function siteSettings(): JsonResponse
    {
        return response()->json(SiteSetting::current()->publicSettings());
    }

    /** Everything the home page needs in one request. */
    public function home(): JsonResponse
    {
        $featured = Trek::active()->where('is_featured', true)->orderBy('id')->take(4)->get();
        if ($featured->isEmpty()) {
            $featured = Trek::active()->orderBy('id')->take(4)->get();
        }

        return response()->json([
            'treks' => $featured,
            'destinations' => Destination::orderBy('sort_order')->get(),
            'activities' => Activity::orderBy('sort_order')->get(),
            'guides' => Guide::orderBy('sort_order')->take(4)->get(),
            'testimonials' => Testimonial::where('is_active', true)->latest()->take(3)->get(),
            'posts' => Post::published()->take(3)->get(),
            'faqs' => Faq::orderBy('sort_order')->get(),
        ]);
    }

    /** /api/treks?destination=nepal&activity=trekking&duration=6-10 */
    public function treks(Request $request): JsonResponse
    {
        $q = Trek::active()->with('trekRegion:id,name,slug,sort_order')->orderBy('id');

        if ($destination = $request->string('destination')->toString()) {
            $q->where('destination', $destination);
        }
        // Only treks live in this table, so any other activity returns nothing.
        if (($activity = $request->string('activity')->toString()) && $activity !== 'trekking') {
            $q->whereRaw('1 = 0');
        }
        $duration = $request->string('duration')->toString();
        if ($duration === '16+') {
            $q->where('days', '>=', 16);
        } elseif (preg_match('/^(\d+)-(\d+)$/', $duration, $m)) {
            $q->whereBetween('days', [(int) $m[1], (int) $m[2]]);
        }

        return response()->json($q->get());
    }

    public function region(string $slug): JsonResponse
    {
        return response()->json(Region::where('slug', $slug)->firstOrFail());
    }

    public function trek(string $slug): JsonResponse
    {
        $trek = Trek::active()->where('slug', $slug)->firstOrFail();
        $details = $trek->details ?? [];
        if (isset($details['gallery']) && is_array($details['gallery'])) {
            $details['gallery'] = array_map(function ($image) {
                if (is_string($image)) {
                    return Trek::imageUrlFor($image);
                }
                if (is_array($image)) {
                    foreach (['url', 'src'] as $key) {
                        if (isset($image[$key]) && is_string($image[$key])) {
                            $image[$key] = Trek::imageUrlFor($image[$key]);
                        }
                    }
                }

                return $image;
            }, $details['gallery']);
        }
        foreach (['route_map_image', 'gear_pdf'] as $field) {
            if (!empty($details[$field]) && is_string($details[$field])) {
                $details[$field.'_url'] = Trek::imageUrlFor($details[$field]);
            }
        }
        $trek->details = $details;

        return response()->json($trek);
    }

    public function tours(): JsonResponse
    {
        return response()->json(Tour::where('is_active', true)->orderBy('id')->get());
    }

    public function activities(): JsonResponse
    {
        return response()->json(Activity::orderBy('sort_order')->get());
    }

    public function destinations(): JsonResponse
    {
        return response()->json(Destination::orderBy('sort_order')->get());
    }

    public function guides(): JsonResponse
    {
        return response()->json(Guide::orderBy('sort_order')->get());
    }

    public function posts(): JsonResponse
    {
        return response()->json(Post::published()->get());
    }

    public function post(string $slug): JsonResponse
    {
        return response()->json(Post::where('is_published', true)->where('slug', $slug)->firstOrFail());
    }

    public function testimonials(): JsonResponse
    {
        return response()->json(Testimonial::where('is_active', true)->latest()->get());
    }

    public function faqs(): JsonResponse
    {
        return response()->json(Faq::orderBy('sort_order')->get());
    }
}
