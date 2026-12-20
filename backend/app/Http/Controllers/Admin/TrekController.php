<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesForms;
use App\Http\Controllers\Admin\Concerns\ProvidesSeoFields;
use App\Http\Controllers\Admin\Concerns\SanitizesRichText;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Region;
use App\Models\Trek;
use Illuminate\Support\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
            ]),
            'regions' => $this->regionOptions(),
            'categories' => $this->categoryOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $trek = new Trek;
        $mediaToDelete = [];
        $trek->fill($this->validated($request, $trek, $mediaToDelete))->save();
        $this->deletePendingMedia($mediaToDelete);

        return redirect()->route('admin.treks.index')->with('success', "“{$trek->name}” created.");
    }

    public function edit(Trek $trek): View
    {
        return view('admin.treks.form', [
            'trek' => $trek,
            'regions' => $this->regionOptions(),
            'categories' => $this->categoryOptions(),
        ]);
    }

    public function update(Request $request, Trek $trek): RedirectResponse
    {
        $mediaToDelete = [];
        $trek->update($this->validated($request, $trek, $mediaToDelete));
        $this->deletePendingMedia($mediaToDelete);

        return redirect()->route('admin.treks.index')->with('success', "“{$trek->name}” updated.");
    }

    public function destroy(Trek $trek): RedirectResponse
    {
        $details = is_array($trek->details) ? $trek->details : [];
        $trek->delete();
        Trek::deleteUploadedImage($trek->image);
        foreach (is_array($details['gallery'] ?? null) ? $details['gallery'] : [] as $path) {
            if (is_string($path)) {
                $this->deleteTrekMedia($path, 'treks/gallery');
            }
        }
        $this->deleteTrekMedia($details['route_map_image'] ?? null, 'treks/maps');
        $this->deleteTrekMedia($details['gear_pdf'] ?? null, 'treks/gear');

        return back()->with('success', 'Trek deleted.');
    }

    private function validated(Request $request, Trek $trek, array &$mediaToDelete): array
    {
        $existingDetails = is_array($trek->details) ? $trek->details : [];
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'destination' => ['required', 'in:nepal,bhutan,tibet'],
            'region_id' => ['required', 'integer', 'exists:regions,id'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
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
            'detail_mountain_range' => ['nullable', 'string', 'max:255'],
            'detail_walking_days' => ['nullable', 'integer', 'min:0', 'max:60'],
            'detail_accommodation_short' => ['nullable', 'string', 'max:255'],
            'detail_old_price' => ['nullable', 'numeric', 'min:0'],
            'detail_cost_note' => ['nullable', 'string', 'max:3000'],
            'detail_highlights' => ['nullable', 'string', 'max:10000'],
            'detail_why_choose' => ['nullable', 'array', 'max:20'],
            'detail_why_choose.*' => ['array'],
            'detail_why_choose.*.title' => ['nullable', 'string', 'max:255'],
            'detail_why_choose.*.text' => ['nullable', 'string', 'max:2000'],
            'detail_best_time' => ['nullable', 'string', 'max:20000'],
            'detail_walking_hours' => ['nullable', 'string', 'max:100'],
            'detail_group_size' => ['nullable', 'string', 'max:100'],
            'detail_terrain' => ['nullable', 'string', 'max:20000'],
            'detail_fitness' => ['nullable', 'string', 'max:20000'],
            'detail_private_price' => ['nullable', 'numeric', 'min:0'],
            'detail_route_map_image' => ['nullable', 'string', 'max:2048'],
            'detail_elevation_profile' => ['nullable', 'string', 'max:10000'],
            'detail_permits' => ['nullable', 'string', 'max:5000'],
            'detail_kathmandu_accommodation' => ['nullable', 'string', 'max:2000'],
            'detail_accommodation' => ['nullable', 'string', 'max:2000'],
            'detail_meals' => ['nullable', 'string', 'max:2000'],
            'detail_transportation' => ['nullable', 'string', 'max:2000'],
            'detail_altitude_sickness' => ['nullable', 'string', 'max:20000'],
            'detail_safety' => ['nullable', 'string', 'max:20000'],
            'detail_faqs' => ['nullable', 'array', 'max:30'],
            'detail_faqs.*' => ['array'],
            'detail_faqs.*.question' => ['nullable', 'string', 'max:1000'],
            'detail_faqs.*.answer' => ['nullable', 'string', 'max:5000'],
            'detail_gallery' => ['nullable', 'string', 'max:10000'],
            'detail_gear_groups' => ['nullable', 'array', 'max:20'],
            'detail_gear_groups.*' => ['array'],
            'detail_gear_groups.*.group' => ['nullable', 'string', 'max:100'],
            'detail_gear_groups.*.icon' => ['nullable', 'string', 'max:80'],
            'detail_gear_groups.*.items' => ['nullable', 'string', 'max:5000'],
            'gallery_new' => ['nullable', 'array', 'max:12'],
            'gallery_new.*' => ['file', 'mimes:jpg,jpeg,png,webp,gif,bmp,tif,tiff,svg,ico,svgz,avif,heic,heif', 'max:4096'],
            'gallery_remove' => ['nullable', 'array'],
            'gallery_remove.*' => ['string', 'max:2048'],
            'route_map_upload' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,bmp,tif,tiff,svg,ico,svgz,avif,heic,heif', 'max:4096'],
            'remove_route_map_upload' => ['nullable', 'boolean'],
            'gear_pdf_upload' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'remove_gear_pdf_upload' => ['nullable', 'boolean'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,bmp,tif,tiff,svg,ico,svgz,avif,heic,heif', 'max:4096'],
            ...$this->seoRules(),
        ]);

        $selectedRegion = Region::findOrFail($data['region_id']);
        $data['region'] = $selectedRegion->name;

        $detailTextFields = [
            'introduction' => 'introduction',
            'main_attraction' => 'main_attraction',
            'mountain_range' => 'mountain_range',
            'accommodation_short' => 'accommodation_short',
            'cost_note' => 'cost_note',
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
        $richDetailFields = ['best_time', 'terrain', 'fitness', 'altitude_sickness', 'safety'];
        $details = $existingDetails;
        foreach ($detailTextFields as $input => $key) {
            $rawValue = $data["detail_{$input}"] ?? '';
            $value = in_array($key, $richDetailFields, true)
                ? ($this->sanitizeRichText($rawValue) ?? '')
                : trim($rawValue);
            if ($value !== '') {
                $details[$key] = $value;
            } else {
                unset($details[$key]);
            }
            unset($data["detail_{$input}"]);
        }
        foreach (['walking_days', 'old_price'] as $field) {
            $value = $data["detail_{$field}"] ?? null;
            if ($value !== null && $value !== '') {
                $details[$field] = $field === 'walking_days' ? (int) $value : (float) $value;
            } else {
                unset($details[$field]);
            }
            unset($data["detail_{$field}"]);
        }
        foreach ([
            'highlights' => 'detail_highlights',
            'permits' => 'detail_permits',
        ] as $key => $input) {
            $values = $this->lines($data[$input] ?? '');
            if ($values) {
                $details[$key] = $values;
            } else {
                unset($details[$key]);
            }
            unset($data[$input]);
        }
        $whyChoose = [];
        foreach ($data['detail_why_choose'] ?? [] as $item) {
            $title = trim($item['title'] ?? '');
            $text = trim($item['text'] ?? '');
            if ($title === '' && $text === '') {
                continue;
            }
            $whyChoose[] = array_filter(['title' => $title, 'text' => $text], fn ($value) => $value !== '');
        }
        if ($whyChoose) {
            $details['why_choose'] = $whyChoose;
        } else {
            unset($details['why_choose']);
        }
        unset($data['detail_why_choose']);
        $gearGroups = [];
        foreach ($data['detail_gear_groups'] ?? [] as $group) {
            $name = trim($group['group'] ?? '');
            $items = $this->lines($group['items'] ?? '');
            if ($name === '' && !$items) {
                continue;
            }
            if ($name === '' || !$items) {
                throw ValidationException::withMessages([
                    'detail_gear_groups' => 'Give every packing group a name and at least one item.',
                ]);
            }
            $gearGroups[] = [
                'group' => $name,
                'icon' => trim($group['icon'] ?? ''),
                'items' => $items,
            ];
        }
        if ($gearGroups) {
            $details['gear_list'] = $gearGroups;
            $details['packing_list'] = array_merge(...array_column($gearGroups, 'items'));
        } else {
            unset($details['gear_list'], $details['packing_list']);
        }
        unset($data['detail_gear_groups']);
        $price = $data['detail_private_price'] ?? null;
        if ($price !== null && $price !== '') {
            $details['private_price'] = (float) $price;
        } else {
            unset($details['private_price']);
        }
        unset($data['detail_private_price']);

        $mapImage = trim($data['detail_route_map_image'] ?? '');
        if ($mapImage !== '') {
            $this->validateMediaPath($mapImage, 'detail_route_map_image');
            $details['route_map_image'] = $mapImage;
        } else {
            unset($details['route_map_image']);
        }
        unset($data['detail_route_map_image']);

        $details['elevation_profile'] = $this->elevationProfile($data['detail_elevation_profile'] ?? '');
        $details['faqs'] = $this->faqs($data['detail_faqs'] ?? []);
        unset($data['detail_elevation_profile'], $data['detail_faqs']);
        $data['itinerary'] = $this->itineraryDays($data['itinerary_days'] ?? []);
        unset($data['itinerary_days']);

        $gallery = is_array($existingDetails['gallery'] ?? null) ? $existingDetails['gallery'] : [];
        $removeGallery = array_intersect($data['gallery_remove'] ?? [], $gallery);
        $gallery = array_values(array_filter($gallery, fn ($path) => !in_array($path, $removeGallery, true)));
        $galleryPaths = $this->lines($data['detail_gallery'] ?? '');
        foreach ($galleryPaths as $path) {
            $this->validateMediaPath($path, 'detail_gallery');
        }
        $newGalleryFiles = $request->file('gallery_new', []);
        if (count($gallery) + count($galleryPaths) + count($newGalleryFiles) > 12) {
            throw ValidationException::withMessages(['gallery_new' => 'A trek can have at most 12 gallery images.']);
        }
        $storedGallery = [];
        foreach ($newGalleryFiles as $file) {
            $path = $file->store('treks/gallery', 'public');
            if (!$path) {
                foreach ($storedGallery as $storedPath) {
                    $this->deleteTrekMedia($storedPath, 'treks/gallery');
                }
                throw ValidationException::withMessages(['gallery_new' => 'A gallery image could not be saved. Please try again.']);
            }
            $storedGallery[] = $path;
        }
        foreach ($removeGallery as $path) {
            $mediaToDelete[] = [$path, 'treks/gallery'];
        }
        $gallery = array_merge($gallery, $galleryPaths, $storedGallery);
        if ($gallery) {
            $details['gallery'] = array_values(array_unique($gallery));
        } else {
            unset($details['gallery']);
        }
        unset($data['detail_gallery'], $data['gallery_new'], $data['gallery_remove']);

        $previousMapImage = $existingDetails['route_map_image'] ?? null;
        $currentMapImage = $request->boolean('remove_route_map_upload') ? null : ($mapImage !== '' ? $mapImage : null);
        if ($request->hasFile('route_map_upload')) {
            $newMapImage = $request->file('route_map_upload')->store('treks/maps', 'public');
            if (!$newMapImage) {
                throw ValidationException::withMessages(['route_map_upload' => 'The route map could not be saved. Please try again.']);
            }
            $currentMapImage = $newMapImage;
        }
        if ($previousMapImage !== $currentMapImage) {
            $mediaToDelete[] = [$previousMapImage, 'treks/maps'];
        }
        if ($currentMapImage) {
            $details['route_map_image'] = $currentMapImage;
        } else {
            unset($details['route_map_image']);
        }

        $previousGearPdf = $existingDetails['gear_pdf'] ?? null;
        $currentGearPdf = $request->boolean('remove_gear_pdf_upload') ? null : $previousGearPdf;
        if ($request->hasFile('gear_pdf_upload')) {
            $newGearPdf = $request->file('gear_pdf_upload')->store('treks/gear', 'public');
            if (!$newGearPdf) {
                throw ValidationException::withMessages(['gear_pdf_upload' => 'The packing list PDF could not be saved. Please try again.']);
            }
            $currentGearPdf = $newGearPdf;
        }
        if ($previousGearPdf !== $currentGearPdf) {
            $mediaToDelete[] = [$previousGearPdf, 'treks/gear'];
        }
        if ($currentGearPdf) {
            $details['gear_pdf'] = $currentGearPdf;
        } else {
            unset($details['gear_pdf']);
        }
        unset($data['route_map_upload'], $data['remove_route_map_upload'], $data['gear_pdf_upload'], $data['remove_gear_pdf_upload']);

        $data['details'] = array_filter($details, fn ($value) => $value !== [] && $value !== '');
        if (!$data['details']) {
            $data['details'] = null;
        }

        $data['slug'] = $this->uniqueSlug(Trek::class, $data['slug'] ?: $data['name'], $trek->id);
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

    private function faqs(array $input): array
    {
        $faqs = [];
        foreach ($input as $faq) {
            $question = trim($faq['question'] ?? '');
            $answer = trim($faq['answer'] ?? '');
            if ($question === '' && $answer === '') {
                continue;
            }
            if ($question === '' || $answer === '') {
                throw ValidationException::withMessages(['detail_faqs' => 'Complete both the question and answer for each FAQ.']);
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

    private function deleteTrekMedia(?string $path, string $folder): void
    {
        if ($path && str_starts_with($path, $folder.'/')) {
            Storage::disk('public')->delete($path);
        }
    }

    private function deletePendingMedia(array $media): void
    {
        foreach ($media as [$path, $folder]) {
            $this->deleteTrekMedia($path, $folder);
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

    private function categoryOptions(): Collection
    {
        return Category::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->pluck('name', 'id');
    }
}
