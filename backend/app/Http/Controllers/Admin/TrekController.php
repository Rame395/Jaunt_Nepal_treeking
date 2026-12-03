<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesForms;
use App\Http\Controllers\Admin\Concerns\ProvidesSeoFields;
use App\Http\Controllers\Admin\Concerns\SanitizesRichText;
use App\Http\Controllers\Controller;
use App\Models\Region;
use App\Models\Trek;
use Illuminate\Support\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TrekController extends Controller
{
    use HandlesForms, ProvidesSeoFields, SanitizesRichText;

    public function index(Request $request): View
    {
        $treks = Trek::withCount('bookings')
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('region', 'like', "%{$s}%"))
            ->orderBy('id')->paginate(15)->withQueryString();

        return view('admin.treks.index', compact('treks'));
    }

    public function create(): View
    {
        return view('admin.treks.form', [
            'trek' => new Trek([
                'destination' => 'nepal',
                'is_active' => true,
                'includes' => Trek::DEFAULT_INCLUDES,
                'excludes' => Trek::DEFAULT_EXCLUDES,
            ]),
            'regions' => $this->regionOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $trek = new Trek;
        $trek->fill($this->validated($request, $trek))->save();

        return redirect()->route('admin.treks.index')->with('success', "“{$trek->name}” created.");
    }

    public function edit(Trek $trek): View
    {
        return view('admin.treks.form', [
            'trek' => $trek,
            'regions' => $this->regionOptions(),
        ]);
    }

    public function update(Request $request, Trek $trek): RedirectResponse
    {
        $trek->update($this->validated($request, $trek));

        return redirect()->route('admin.treks.index')->with('success', "“{$trek->name}” updated.");
    }

    public function destroy(Trek $trek): RedirectResponse
    {
        Trek::deleteUploadedImage($trek->image);
        $trek->delete();

        return back()->with('success', 'Trek deleted.');
    }

    private function validated(Request $request, Trek $trek): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'destination' => ['required', 'in:nepal,bhutan,tibet'],
            'region_id' => ['required', 'integer', 'exists:regions,id'],
            'days' => ['required', 'integer', 'min:1', 'max:60'],
            'altitude' => ['nullable', 'integer', 'min:0', 'max:9000'],
            'difficulty' => ['required', 'string', 'max:50'],
            'season' => ['nullable', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'summary' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:100000'],
            'itinerary_days' => ['nullable', 'array', 'max:60'],
            'itinerary_days.*' => ['array'],
            'itinerary_days.*.title' => ['nullable', 'string', 'max:255'],
            'itinerary_days.*.description' => ['nullable', 'string', 'max:10000'],
            'itinerary_days.*.altitude' => ['nullable', 'integer', 'min:0', 'max:9000'],
            'itinerary_days.*.duration' => ['nullable', 'string', 'max:100'],
            'itinerary_days.*.meals' => ['nullable', 'string', 'max:255'],
            'itinerary_days.*.accommodation' => ['nullable', 'string', 'max:255'],
            'includes' => ['nullable', 'string'],
            'excludes' => ['nullable', 'string'],
            'detail_introduction' => ['nullable', 'string', 'max:2000'],
            'detail_main_attraction' => ['nullable', 'string', 'max:1000'],
            'detail_highlights' => ['nullable', 'string', 'max:10000'],
            'detail_why_choose' => ['nullable', 'string', 'max:10000'],
            'detail_best_time' => ['nullable', 'string', 'max:2000'],
            'detail_walking_hours' => ['nullable', 'string', 'max:100'],
            'detail_group_size' => ['nullable', 'string', 'max:100'],
            'detail_terrain' => ['nullable', 'string', 'max:2000'],
            'detail_fitness' => ['nullable', 'string', 'max:2000'],
            'detail_private_price' => ['nullable', 'numeric', 'min:0'],
            'detail_route_map_image' => ['nullable', 'string', 'max:2048'],
            'detail_elevation_profile' => ['nullable', 'string', 'max:10000'],
            'detail_permits' => ['nullable', 'string', 'max:5000'],
            'detail_kathmandu_accommodation' => ['nullable', 'string', 'max:2000'],
            'detail_accommodation' => ['nullable', 'string', 'max:2000'],
            'detail_meals' => ['nullable', 'string', 'max:2000'],
            'detail_transportation' => ['nullable', 'string', 'max:2000'],
            'detail_packing_list' => ['nullable', 'string', 'max:5000'],
            'detail_altitude_sickness' => ['nullable', 'string', 'max:3000'],
            'detail_safety' => ['nullable', 'string', 'max:3000'],
            'detail_faqs' => ['nullable', 'string', 'max:10000'],
            'detail_gallery' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'max:4096'],
            ...$this->seoRules(),
        ]);

        $selectedRegion = Region::findOrFail($data['region_id']);
        $data['region'] = $selectedRegion->name;

        $detailTextFields = [
            'introduction' => 'introduction',
            'main_attraction' => 'main_attraction',
            'why_choose' => 'why_choose',
            'best_time' => 'best_time',
            'walking_hours' => 'walking_hours',
            'group_size' => 'group_size',
            'terrain' => 'terrain',
            'fitness' => 'fitness',
            'kathmandu_accommodation' => 'kathmandu_accommodation',
            'accommodation' => 'accommodation',
            'meals' => 'meals',
            'transportation' => 'transportation',
            'altitude_sickness' => 'altitude_sickness',
            'safety' => 'safety',
        ];
        $details = [];
        foreach ($detailTextFields as $input => $key) {
            $value = trim($data["detail_{$input}"] ?? '');
            if ($value !== '') {
                $details[$key] = $value;
            }
            unset($data["detail_{$input}"]);
        }
        foreach ([
            'highlights' => 'detail_highlights',
            'permits' => 'detail_permits',
            'packing_list' => 'detail_packing_list',
            'gallery' => 'detail_gallery',
        ] as $key => $input) {
            $values = $this->lines($data[$input] ?? '');
            if ($key === 'gallery') {
                foreach ($values as $path) {
                    $this->validateMediaPath($path, $input);
                }
            }
            if ($values) {
                $details[$key] = $values;
            }
            unset($data[$input]);
        }
        $price = $data['detail_private_price'] ?? null;
        if ($price !== null && $price !== '') {
            $details['private_price'] = (float) $price;
        }
        unset($data['detail_private_price']);

        $mapImage = trim($data['detail_route_map_image'] ?? '');
        if ($mapImage !== '') {
            $this->validateMediaPath($mapImage, 'detail_route_map_image');
            $details['route_map_image'] = $mapImage;
        }
        unset($data['detail_route_map_image']);

        $details['elevation_profile'] = $this->elevationProfile($data['detail_elevation_profile'] ?? '');
        $details['faqs'] = $this->faqs($data['detail_faqs'] ?? '');
        unset($data['detail_elevation_profile'], $data['detail_faqs']);
        $data['details'] = array_filter($details, fn ($value) => $value !== [] && $value !== '');
        if (!$data['details']) {
            $data['details'] = null;
        }

        $data['slug'] = $this->uniqueSlug(Trek::class, $data['slug'] ?: $data['name'], $trek->id);
        $data['itinerary'] = $this->itineraryDays($data['itinerary_days'] ?? []);
        unset($data['itinerary_days']);
        $data['includes'] = $this->lines($data['includes'] ?? '');
        $data['excludes'] = $this->lines($data['excludes'] ?? '');
        $data['description'] = $this->sanitizeRichText($data['description'] ?? null);
        $data['image'] = $this->storeImage($request, 'image', 'treks', $trek->exists ? $trek : null);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function itineraryDays(array $days): array
    {
        $result = [];
        foreach (array_values($days) as $day) {
            $title = trim($day['title'] ?? '');
            $description = trim($day['description'] ?? '');
            $altitude = $day['altitude'] ?? null;
            $duration = trim($day['duration'] ?? '');
            $meals = trim($day['meals'] ?? '');
            $accommodation = trim($day['accommodation'] ?? '');

            if ($title === '' && $description === '' && !$altitude && $duration === '' && $meals === '' && $accommodation === '') {
                continue;
            }
            if ($title === '') {
                throw ValidationException::withMessages(['itinerary_days' => 'Add a route title for every itinerary day that has other details.']);
            }

            $entry = ['day' => count($result) + 1, 'title' => $title];
            foreach ([
                'description' => $description,
                'altitude' => $altitude,
                'duration' => $duration,
                'meals' => $meals,
                'accommodation' => $accommodation,
            ] as $key => $value) {
                if ($value !== null && $value !== '') {
                    $entry[$key] = $value;
                }
            }
            $result[] = $entry;
        }

        return $result;
    }

    private function elevationProfile(string $input): array
    {
        $points = [];
        foreach ($this->lines($input) as $line) {
            [$label, $altitude] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
            if ($label === '' || !is_numeric($altitude) || (int) $altitude < 0 || (int) $altitude > 9000) {
                throw ValidationException::withMessages(['detail_elevation_profile' => 'Use one “place | altitude in meters” point per line.']);
            }
            $points[] = ['label' => $label, 'altitude' => (int) $altitude];
        }

        return $points;
    }

    private function faqs(string $input): array
    {
        $faqs = [];
        foreach ($this->lines($input) as $line) {
            [$question, $answer] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
            if ($question === '' || $answer === '') {
                throw ValidationException::withMessages(['detail_faqs' => 'Use one “question | answer” pair per line.']);
            }
            $faqs[] = ['question' => $question, 'answer' => $answer];
        }

        return $faqs;
    }

    private function validateMediaPath(string $path, string $field): void
    {
        if (str_starts_with($path, '//')
            || (preg_match('/^[a-z][a-z0-9+.-]*:/i', $path) && !str_starts_with(strtolower($path), 'https://'))) {
            throw ValidationException::withMessages([$field => 'Use a local image path or a secure HTTPS URL.']);
        }
    }

    private function regionOptions(): Collection
    {
        return Region::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->pluck('name', 'id')
            ->prepend('Select a region', '');
    }
}
