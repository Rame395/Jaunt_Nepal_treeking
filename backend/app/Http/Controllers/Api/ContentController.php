<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Association;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\Guide;
use App\Models\HeroSlide;
use App\Models\Page;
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
        $featured = Trek::active()->where('is_featured', true)->orderBy('id')->get();
        if ($featured->isEmpty()) {
            $featured = Trek::active()->orderBy('id')->get();
        }

        return response()->json([
            'hero_slides' => HeroSlide::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'associations' => Association::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'categories' => Category::active()
                ->withCount(['treks' => fn ($q) => $q->active()])
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'treks' => $featured,
            'regions' => Region::orderBy('sort_order')->get(),
            'tours' => Tour::where('is_active', true)->orderBy('id')->take(4)->get(),
            'destinations' => Destination::orderBy('sort_order')->get(),
            'activities' => Activity::orderBy('sort_order')->get(),
            'guides' => Guide::orderBy('sort_order')->take(4)->get(),
            'testimonials' => Testimonial::where('is_active', true)->latest()->take(3)->get(),
            'posts' => Post::published()->take(4)->get(),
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

    public function regions(): JsonResponse
    {
        return response()->json(
            Region::withCount(['treks' => fn ($q) => $q->active()])
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get()
        );
    }

    /** Region page: the region itself plus its active treks (and the categories those treks belong to). */
    public function region(Request $request, string $slug): JsonResponse
    {
        $region = Region::where('slug', $slug)->firstOrFail();

        $treksQuery = $region->treks()
            ->active()
            ->with(['trekRegion:id,name,slug,sort_order', 'category:id,name,slug'])
            ->orderBy('id');

        $duration = $request->string('duration')->toString();
        if ($duration === '16+') {
            $treksQuery->where('days', '>=', 16);
        } elseif (preg_match('/^(\d+)-(\d+)$/', $duration, $m)) {
            $treksQuery->whereBetween('days', [(int) $m[1], (int) $m[2]]);
        }

        $treks = $treksQuery->get();
        $region->setRelation('treks', $treks);

        $categories = $treks->pluck('category')->filter()->unique('id')->values();

        return response()->json(array_merge($region->toArray(), ['categories' => $categories]));
    }

    /** /api/search?q=everest : one box that looks through the whole website. */
    public function search(Request $request): JsonResponse
    {
        $term = trim($request->string('q')->toString());
        if (mb_strlen($term) < 2) {
            return response()->json(['query' => $term, 'total' => 0, 'groups' => []]);
        }

        $like = '%'.addcslashes(mb_substr($term, 0, 80), '%_\\').'%';
        $limit = min(max($request->integer('limit', 5), 1), 12);
        $groups = [];

        $treks = Trek::active()->with('trekRegion:id,name,slug')
            ->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('region', 'like', $like)->orWhere('summary', 'like', $like))
            ->orderBy('id')->limit($limit)->get();
        if ($treks->isNotEmpty()) {
            $groups[] = ['key' => 'treks', 'label' => 'Treks', 'items' => $treks->map(fn ($t) => [
                'title' => $t->name, 'meta' => trim(($t->region ? $t->region.' Region' : '').($t->days ? ' · '.$t->days.' days' : '')),
                'url' => '/trekking/'.$t->slug, 'image' => $t->image_url,
            ])->all()];
        }

        $regions = Region::where(fn ($q) => $q->where('name', 'like', $like)->orWhere('description', 'like', $like))
            ->orderBy('sort_order')->limit($limit)->get();
        if ($regions->isNotEmpty()) {
            $groups[] = ['key' => 'regions', 'label' => 'Regions', 'items' => $regions->map(fn ($r) => [
                'title' => $r->name.' Region', 'meta' => 'Trekking region', 'url' => '/regions/'.$r->slug, 'image' => $r->image_url,
            ])->all()];
        }

        $categories = Category::active()
            ->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('description', 'like', $like))
            ->orderBy('sort_order')->limit($limit)->get();
        if ($categories->isNotEmpty()) {
            $groups[] = ['key' => 'categories', 'label' => 'Categories', 'items' => $categories->map(fn ($c) => [
                'title' => $c->name, 'meta' => 'Adventure category', 'url' => '/categories/'.$c->slug, 'image' => $c->image_url,
            ])->all()];
        }

        $tours = Tour::where('is_active', true)
            ->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('place', 'like', $like)->orWhere('description', 'like', $like))
            ->orderBy('id')->limit($limit)->get();
        if ($tours->isNotEmpty()) {
            $groups[] = ['key' => 'tours', 'label' => 'Tours', 'items' => $tours->map(fn ($t) => [
                'title' => $t->name, 'meta' => trim(($t->place ?: '').($t->days ? ' · '.$t->days.' days' : '')), 'url' => '/tours', 'image' => $t->image_url,
            ])->all()];
        }

        $activities = Activity::where(fn ($q) => $q->where('name', 'like', $like)->orWhere('text', 'like', $like))
            ->orderBy('sort_order')->limit($limit)->get();
        if ($activities->isNotEmpty()) {
            $groups[] = ['key' => 'activities', 'label' => 'Activities', 'items' => $activities->map(fn ($a) => [
                'title' => $a->name, 'meta' => $a->meta ?: 'Activity', 'url' => '/activities/'.$a->slug, 'image' => null,
            ])->all()];
        }

        $destinations = Destination::where(fn ($q) => $q->where('name', 'like', $like)->orWhere('tagline', 'like', $like))
            ->orderBy('sort_order')->limit($limit)->get();
        if ($destinations->isNotEmpty()) {
            $groups[] = ['key' => 'destinations', 'label' => 'Destinations', 'items' => $destinations->map(fn ($d) => [
                'title' => $d->name, 'meta' => $d->tagline ?: 'Destination', 'url' => '/destinations', 'image' => $d->image_url,
            ])->all()];
        }

        $posts = Post::published()
            ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('excerpt', 'like', $like)->orWhere('category', 'like', $like))
            ->limit($limit)->get();
        if ($posts->isNotEmpty()) {
            $groups[] = ['key' => 'posts', 'label' => 'Blog', 'items' => $posts->map(fn ($p) => [
                'title' => $p->title, 'meta' => $p->category ?: 'Article', 'url' => '/blog/'.$p->slug, 'image' => $p->image_url,
            ])->all()];
        }

        $pages = Page::active()
            ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('lead', 'like', $like))
            ->orderBy('sort_order')->limit($limit)->get();
        if ($pages->isNotEmpty()) {
            $groups[] = ['key' => 'pages', 'label' => 'Pages', 'items' => $pages->map(fn ($p) => [
                'title' => $p->title, 'meta' => $p->eyebrow ? ucwords(strtolower($p->eyebrow)) : 'Page', 'url' => '/'.$p->slug, 'image' => $p->image_url,
            ])->all()];
        }

        return response()->json([
            'query' => $term,
            'total' => collect($groups)->sum(fn ($g) => count($g['items'])),
            'groups' => $groups,
        ]);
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

    /** Light list of published standalone pages (for menus and links). */
    public function pages(): JsonResponse
    {
        Page::seedDefaults();

        return response()->json(
            Page::active()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(['id', 'slug', 'title', 'template', 'menu_group', 'sort_order'])
                ->makeHidden('image_url')
        );
    }

    /** One published standalone page with all its structured sections. */
    public function page(string $slug): JsonResponse
    {
        Page::seedDefaults();

        $page = Page::active()->where('slug', $slug)->firstOrFail();

        return response()->json($page->toPublicArray());
    }

    public function categories(): JsonResponse
    {
        return response()->json(
            Category::active()
                ->withCount(['treks' => fn ($q) => $q->active()])
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
        );
    }

    public function category(Request $request, string $slug): JsonResponse
    {
        $category = Category::active()->where('slug', $slug)->firstOrFail();

        $treksQuery = $category->treks()
            ->active()
            ->with('trekRegion:id,name,slug,sort_order')
            ->orderBy('id');

        if ($destination = $request->string('destination')->toString()) {
            $treksQuery->where('destination', $destination);
        }

        $duration = $request->string('duration')->toString();
        if ($duration === '16+') {
            $treksQuery->where('days', '>=', 16);
        } elseif (preg_match('/^(\d+)-(\d+)$/', $duration, $m)) {
            $treksQuery->whereBetween('days', [(int) $m[1], (int) $m[2]]);
        }

        return response()->json([
            'category' => $category,
            'treks' => $treksQuery->get(),
        ]);
    }
}
