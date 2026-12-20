@extends('admin.layout')
@section('title', $trek->exists ? 'Edit trek' : 'Add trek')

@php
    $details = $trek->details ?? [];
    $gearGroups = old('detail_gear_groups');
    if (!is_array($gearGroups)) {
        $gearGroups = collect($details['gear_list'] ?? [])->filter(fn ($group) => is_array($group))
            ->map(fn ($group) => [
                'group' => $group['group'] ?? '',
                'icon' => $group['icon'] ?? '',
                'items' => implode(PHP_EOL, (array) ($group['items'] ?? [])),
            ])->all();
        if (!$gearGroups && !empty($details['packing_list'])) {
            $gearGroups = [[
                'group' => 'What to pack',
                'icon' => 'fa-suitcase-rolling',
                'items' => implode(PHP_EOL, (array) $details['packing_list']),
            ]];
        }
    }
    if (!$gearGroups) $gearGroups = [[]];
    $galleryPaths = collect($details['gallery'] ?? [])->filter(fn ($path) => is_string($path) && $path !== '')->values();
    $galleryHasError = collect($errors->getBag('default')->keys())->contains(fn ($key) => str_starts_with($key, 'gallery_new'));
    $whyChooseHasError = collect($errors->getBag('default')->keys())->contains(fn ($key) => str_starts_with($key, 'detail_why_choose'));
    $faqsHasError = collect($errors->getBag('default')->keys())->contains(fn ($key) => str_starts_with($key, 'detail_faqs'));
    $mediaUrl = function ($path) {
        if (!is_string($path) || $path === '') return '';
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) return $path;
        return \App\Models\Trek::imageUrlFor($path) ?? '';
    };
    $itineraryDays = old('itinerary_days');
    if (!is_array($itineraryDays)) {
        $itineraryDays = collect($trek->itinerary ?? [])->map(function ($day) {
            return is_array($day) ? $day : ['title' => (string) $day];
        })->all();
    }
    if (!$itineraryDays) $itineraryDays = [[]];

    $lineValue = function ($key) use ($details) {
        $value = $details[$key] ?? [];
        $value = is_array($value) ? $value : [$value];
        $value = array_map(fn ($item) => is_scalar($item) ? (string) $item : '', $value);
        return old('detail_'.$key, implode(PHP_EOL, array_filter($value, fn ($item) => $item !== '')));
    };
    $elevationValue = old('detail_elevation_profile', collect($details['elevation_profile'] ?? [])
        ->filter(fn ($point) => is_array($point))
        ->map(fn ($point) => ($point['label'] ?? '').' | '.($point['altitude'] ?? $point['alt'] ?? ''))->implode(PHP_EOL));
    $faqItems = old('detail_faqs');
    if (!is_array($faqItems)) {
        $faqItems = collect($details['faqs'] ?? [])->filter(fn ($faq) => is_array($faq))
            ->map(fn ($faq) => [
                'question' => $faq['question'] ?? $faq['q'] ?? '',
                'answer' => $faq['answer'] ?? $faq['a'] ?? '',
            ])->all();
    }
    if (!$faqItems) $faqItems = [[]];
    $whyChooseItems = old('detail_why_choose');
    if (!is_array($whyChooseItems)) {
        $whyChooseItems = collect($details['why_choose'] ?? [])->map(function ($item) {
            return is_array($item)
                ? ['title' => $item['title'] ?? '', 'text' => $item['text'] ?? $item['description'] ?? '']
                : ['title' => is_scalar($item) ? (string) $item : '', 'text' => ''];
        })->all();
    }
    if (!$whyChooseItems) $whyChooseItems = [[]];
@endphp

@push('head')
<style>
    .trek-form-tabs { display: flex; flex-wrap: nowrap; gap: 4px; overflow-x: auto; border-bottom: 1px solid var(--line); scrollbar-width: thin; }
    .trek-form-tabs .nav-link { padding: 10px 16px; border: 0; border-bottom: 2px solid transparent; border-radius: 0; color: var(--muted); font-weight: 600; white-space: nowrap; }
    .trek-form-tabs .nav-link:hover { color: var(--brand); }
    .trek-form-tabs .nav-link.active { border-bottom-color: var(--brand); color: var(--brand); background: transparent; }
    .trek-tab-pane { padding: 24px 0 4px; }
    .itinerary-day { padding: 18px; border: 1px solid var(--line); border-radius: 12px; background: #fbfcfe; }
    .gear-group { padding: 16px; border: 1px solid var(--line); border-radius: 12px; background: #fbfcfe; }
    .trek-gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); gap: 10px; }
    .trek-gallery-item { position: relative; margin: 0; cursor: pointer; }
    .trek-gallery-item img { width: 100%; aspect-ratio: 1; border: 1px solid var(--line); border-radius: 10px; object-fit: cover; }
    .trek-gallery-item input { position: absolute; top: 6px; left: 6px; z-index: 1; }
    .trek-gallery-item input:checked ~ img { opacity: .35; outline: 3px solid #c6a15b; }
    .trek-gallery-item span { display: block; margin-top: 3px; color: var(--muted); font-size: .72rem; text-align: center; }
    @media (max-width: 575.98px) { .trek-form-tabs .nav-link { padding: 9px 12px; } .trek-tab-pane { padding-top: 18px; } }
</style>
@endpush

@section('content')
<x-admin.form-page :action="$trek->exists ? route('admin.treks.update', $trek) : route('admin.treks.store')" :model="$trek" :back="route('admin.treks.index')" files>
    <div class="col-12">
        <ul class="nav nav-tabs trek-form-tabs" id="trek-form-tabs" role="tablist">
            @foreach (['basics' => 'Basics', 'overview' => 'Overview', 'itinerary' => 'Itinerary', 'details' => 'Trek details', 'cost' => 'Cost & gear', 'photos' => 'Photos & map', 'faqs' => 'FAQs', 'seo' => 'SEO'] as $tab => $label)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $loop->first ? 'active' : '' }}" id="trek-tab-{{ $tab }}-button"
                        data-bs-toggle="tab" data-bs-target="#trek-tab-{{ $tab }}" type="button" role="tab"
                        aria-controls="trek-tab-{{ $tab }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $label }}</button>
                </li>
            @endforeach
        </ul>

        <div class="tab-content" id="trek-form-tab-content">
            <section class="tab-pane fade show active trek-tab-pane" id="trek-tab-basics" role="tabpanel" aria-labelledby="trek-tab-basics-button" tabindex="0">
                <div class="row g-4">
                    <x-admin.field name="name" label="Trek name" :value="$trek->name" required col="col-md-8" />
                    <x-admin.field name="slug" label="URL slug" :value="$trek->slug" col="col-md-4" help="Leave empty to generate from the name." />
                    <x-admin.field name="destination" label="Country" type="select" :value="$trek->destination" :options="['nepal' => 'Nepal', 'bhutan' => 'Bhutan', 'tibet' => 'Tibet']" col="col-md-4" />
                    <div class="col-md-4">
                        <label class="form-label" for="f-region_id">Region <span class="text-danger">*</span></label>
                        <select id="f-region_id" name="region_id" class="form-select @error('region_id') is-invalid @enderror" required>
                            @foreach ($regions as $regionId => $regionName)
                                <option value="{{ $regionId }}" @selected((string) old('region_id', $trek->region_id) === (string) $regionId)>{{ $regionName }}</option>
                            @endforeach
                        </select>
                        @error('region_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">The selected region groups this trek in the website navigation.</div>
                        <a class="small" href="{{ route('admin.regions.index') }}">Manage regions</a>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="f-category_id">Adventure category</label>
                        <select id="f-category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">Uncategorized</option>
                            @foreach ($categories as $categoryId => $categoryName)
                                <option value="{{ $categoryId }}" @selected((string) old('category_id', $trek->category_id) === (string) $categoryId)>{{ $categoryName }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Shows this trek on the matching category page.</div>
                        <a class="small" href="{{ route('admin.categories.index') }}">Manage categories</a>
                    </div>
                    <x-admin.field name="detail_mountain_range" label="Mountain range" :value="old('detail_mountain_range', $details['mountain_range'] ?? '')" col="col-md-4" placeholder="e.g. Khumbu Himalaya" help="Leave empty to use the region name." />
                    <x-admin.field name="difficulty" label="Difficulty" type="select" :value="$trek->difficulty" :options="array_combine(\App\Models\Trek::DIFFICULTIES, \App\Models\Trek::DIFFICULTIES)" col="col-md-4" />
                    <x-admin.field name="days" label="Total days" type="number" min="1" :value="$trek->days" required col="col-md-3" />
                    <x-admin.field name="detail_walking_days" label="Walking days" type="number" min="0" max="60" :value="old('detail_walking_days', $details['walking_days'] ?? '')" col="col-md-3" />
                    <x-admin.field name="altitude" label="Maximum altitude (m)" type="number" min="0" :value="$trek->altitude" col="col-md-3" />
                    <x-admin.field name="season" label="Best season" :value="$trek->season" col="col-md-3" placeholder="Mar–May, Sep–Nov" />
                    <x-admin.field name="detail_accommodation_short" label="Accommodation (short)" :value="old('detail_accommodation_short', $details['accommodation_short'] ?? '')" col="col-md-4" placeholder="Hotel & teahouse" />
                    <x-admin.field name="detail_group_size" label="Group size" :value="old('detail_group_size', $details['group_size'] ?? '')" col="col-md-4" placeholder="1–12 people" />
                    <x-admin.field name="price" label="Group price per person (USD)" type="number" step="0.01" min="0" :value="$trek->price" required col="col-md-4" />
                    <x-admin.field name="detail_private_price" label="Private price per person (USD)" type="number" step="0.01" min="0" :value="old('detail_private_price', $details['private_price'] ?? '')" col="col-md-4" help="Optional. Shown in the Cost section." />
                    <x-admin.field name="detail_old_price" label="Old price (struck through)" type="number" step="0.01" min="0" :value="old('detail_old_price', $details['old_price'] ?? '')" col="col-md-4" help="Optional. Shown only when higher than the group price." />
                    <div class="col-md-6"><x-admin.field name="is_active" label="Show on website" type="checkbox" :value="$trek->is_active" /></div>
                    <div class="col-md-6"><x-admin.field name="is_featured" label="Feature on home page" type="checkbox" :value="$trek->is_featured" /></div>
                </div>
            </section>

            <section class="tab-pane fade trek-tab-pane" id="trek-tab-overview" role="tabpanel" aria-labelledby="trek-tab-overview-button" tabindex="0">
                <div class="row g-4">
                    <x-admin.field name="summary" label="Short summary" type="textarea" rows="3" :value="$trek->summary" help="A concise introduction shown in trek cards and previews." />
                    <x-admin.field name="detail_introduction" label="Introduction" type="textarea" rows="4" :value="old('detail_introduction', $details['introduction'] ?? '')" help="Shown in the introduction section near the trip facts." />
                    <x-admin.field name="detail_main_attraction" label="Main attraction" :value="old('detail_main_attraction', $details['main_attraction'] ?? '')" />
                    <x-admin.field name="detail_highlights" label="Route highlights (one per line)" type="textarea" rows="5" :value="$lineValue('highlights')" help="Leave empty to hide the highlights section." />
                    <div class="col-12 {{ $whyChooseHasError ? 'is-invalid' : '' }}">
                        <div class="d-flex align-items-center justify-content-between gap-3 mb-2">
                            <div><label class="form-label mb-0">Why choose this trek?</label><p class="form-text mb-0">Add specific reasons for choosing this trek.</p></div>
                            <button class="btn btn-sm btn-outline-primary flex-shrink-0" type="button" id="add-why-choose"><i class="fa-solid fa-plus me-1"></i>Add reason</button>
                        </div>
                        <div id="why-choose-items" class="d-grid gap-3">
                            @foreach ($whyChooseItems as $index => $item)
                                <div class="gear-group why-choose-item" data-index="{{ $index }}">
                                    <div class="d-flex justify-content-between align-items-center mb-3"><strong>Reason {{ $index + 1 }}</strong><button class="btn btn-sm btn-light text-danger" type="button" data-remove-why-choose><i class="fa-solid fa-trash me-1"></i>Remove</button></div>
                                    <div class="row g-3">
                                        <div class="col-md-4"><label class="form-label">Title</label><input class="form-control" name="detail_why_choose[{{ $index }}][title]" value="{{ $item['title'] ?? '' }}"></div>
                                        <div class="col-md-8"><label class="form-label">Description</label><textarea class="form-control" rows="2" name="detail_why_choose[{{ $index }}][text]">{{ $item['text'] ?? '' }}</textarea></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @if ($whyChooseHasError)<div class="text-danger small mt-2">Complete each reason with a title or description.</div>@endif
                    </div>
                    <x-admin.field name="description" label="Trek overview" type="textarea" rows="12" :value="$trek->description" data-rich-editor
                        help="Use the rich-text editor for the full overview, including headings, tables, links, and images." />
                </div>
            </section>

            <section class="tab-pane fade trek-tab-pane" id="trek-tab-itinerary" role="tabpanel" aria-labelledby="trek-tab-itinerary-button" tabindex="0">
                <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
                    <div>
                        <h2 class="h5 mb-1">Day-by-day itinerary</h2>
                        <p class="text-secondary small mb-0">Add the confirmed route for each day. Leave optional details blank if they are not confirmed.</p>
                    </div>
                    <button class="btn btn-sm btn-outline-primary" type="button" id="add-itinerary-day"><i class="fa-solid fa-plus me-1"></i>Add day</button>
                </div>
                <div id="itinerary-days" class="d-grid gap-3 @error('itinerary_days') is-invalid @enderror">
                    @foreach ($itineraryDays as $index => $day)
                        <div class="itinerary-day" data-index="{{ $index }}">
                            <div class="d-flex justify-content-between align-items-center mb-3"><strong>Day {{ $index + 1 }}</strong><button class="btn btn-sm btn-light text-danger" type="button" data-remove-itinerary-day><i class="fa-solid fa-trash me-1"></i>Remove day</button></div>
                            <div class="row g-3">
                                <x-admin.field name="itinerary_days[{{ $index }}][title]" label="Route / title" :value="$day['title'] ?? ''" col="col-md-8" />
                                <x-admin.field name="itinerary_days[{{ $index }}][altitude]" label="Altitude (m)" type="number" min="0" max="9000" :value="$day['altitude'] ?? $day['elevation'] ?? ''" col="col-md-4" />
                                <x-admin.field name="itinerary_days[{{ $index }}][description]" label="Day description" type="textarea" rows="3" :value="$day['description'] ?? $day['text'] ?? ''" col="col-12" />
                                <x-admin.field name="itinerary_days[{{ $index }}][duration]" label="Walking duration" :value="$day['duration'] ?? $day['hours'] ?? ''" col="col-md-4" />
                                <x-admin.field name="itinerary_days[{{ $index }}][meals]" label="Meals" :value="$day['meals'] ?? ''" col="col-md-4" />
                                <x-admin.field name="itinerary_days[{{ $index }}][accommodation]" label="Accommodation" :value="$day['accommodation'] ?? $day['stay'] ?? ''" col="col-md-4" />
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="tab-pane fade trek-tab-pane" id="trek-tab-details" role="tabpanel" aria-labelledby="trek-tab-details-button" tabindex="0">
                <div class="row g-4">
                    <x-admin.field name="detail_best_time" label="Best time to trek" type="textarea" rows="4" :value="old('detail_best_time', $details['best_time'] ?? '')" data-rich-editor help="Add trek-specific seasonal guidance. Leave empty to show only the best-season field." />
                    <x-admin.field name="detail_walking_hours" label="Typical walking hours per day" :value="old('detail_walking_hours', $details['walking_hours'] ?? '')" col="col-md-3" />
                    <x-admin.field name="detail_terrain" label="Terrain and trail conditions" type="textarea" rows="3" :value="old('detail_terrain', $details['terrain'] ?? '')" data-rich-editor col="col-md-6" />
                    <x-admin.field name="detail_fitness" label="Fitness preparation" type="textarea" rows="3" :value="old('detail_fitness', $details['fitness'] ?? '')" data-rich-editor col="col-md-6" />
                    <x-admin.field name="detail_altitude_sickness" label="Altitude sickness guidance" type="textarea" rows="4" :value="old('detail_altitude_sickness', $details['altitude_sickness'] ?? '')" data-rich-editor col="col-md-6" />
                    <x-admin.field name="detail_safety" label="Safety and emergency arrangements" type="textarea" rows="4" :value="old('detail_safety', $details['safety'] ?? '')" data-rich-editor col="col-md-6" />
                </div>
            </section>

            <section class="tab-pane fade trek-tab-pane" id="trek-tab-cost" role="tabpanel" aria-labelledby="trek-tab-cost-button" tabindex="0">
                <div class="row g-4">
                    <x-admin.field name="detail_cost_note" label="Cost notes" type="textarea" rows="3" :value="old('detail_cost_note', $details['cost_note'] ?? '')" help="Optional notes shown below trek pricing." />
                    <x-admin.field name="detail_permits" label="Permits and fees (one per line)" type="textarea" rows="4" :value="$lineValue('permits')" col="col-md-6" />
                    <x-admin.field name="includes" label="What's included (one item per line)" type="textarea" rows="5" :value="implode(PHP_EOL, $trek->includes ?? [])" col="col-md-6" />
                    <x-admin.field name="excludes" label="Not included (one item per line)" type="textarea" rows="5" :value="implode(PHP_EOL, $trek->excludes ?? [])" col="col-md-6" />
                    <x-admin.field name="detail_kathmandu_accommodation" label="Kathmandu accommodation" type="textarea" rows="3" :value="old('detail_kathmandu_accommodation', $details['kathmandu_accommodation'] ?? '')" col="col-md-6" />
                    <x-admin.field name="detail_accommodation" label="Trekking accommodation" type="textarea" rows="3" :value="old('detail_accommodation', $details['accommodation'] ?? '')" col="col-md-6" />
                    <x-admin.field name="detail_meals" label="Food and meals" type="textarea" rows="3" :value="old('detail_meals', $details['meals'] ?? '')" col="col-md-6" />
                    <x-admin.field name="detail_transportation" label="Transportation" type="textarea" rows="3" :value="old('detail_transportation', $details['transportation'] ?? '')" col="col-md-6" />
                    <div class="col-12">
                        <div class="d-flex align-items-center justify-content-between gap-3 mb-2">
                            <div><label class="form-label mb-0">Packing list groups</label><p class="form-text mb-0">Add groups such as Clothing or Equipment. Leave empty to hide the section.</p></div>
                            <button class="btn btn-sm btn-outline-primary flex-shrink-0" type="button" id="add-gear-group"><i class="fa-solid fa-plus me-1"></i>Add group</button>
                        </div>
                        <div id="gear-groups" class="d-grid gap-3 @error('detail_gear_groups') is-invalid @enderror">
                            @foreach ($gearGroups as $index => $group)
                                <div class="gear-group" data-index="{{ $index }}">
                                    <div class="d-flex justify-content-between align-items-center mb-3"><strong>Group {{ $index + 1 }}</strong><button class="btn btn-sm btn-light text-danger" type="button" data-remove-gear-group><i class="fa-solid fa-trash me-1"></i>Remove</button></div>
                                    <div class="row g-3">
                                        <div class="col-md-5"><label class="form-label">Group name</label><input class="form-control" name="detail_gear_groups[{{ $index }}][group]" value="{{ $group['group'] ?? '' }}"></div>
                                        <div class="col-md-3"><label class="form-label">Icon class</label><input class="form-control" name="detail_gear_groups[{{ $index }}][icon]" value="{{ $group['icon'] ?? '' }}" placeholder="fa-shirt"></div>
                                        <div class="col-md-4"><label class="form-label">Items (one per line)</label><textarea class="form-control" rows="3" name="detail_gear_groups[{{ $index }}][items]">{{ $group['items'] ?? '' }}</textarea></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="gear-pdf-upload">Packing list PDF (optional)</label>
                        @if (!empty($details['gear_pdf']))
                            <div class="mb-2"><a href="{{ $mediaUrl($details['gear_pdf']) }}" target="_blank" rel="noreferrer">View current packing list PDF</a></div>
                            <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="remove_gear_pdf_upload" value="1" id="remove-gear-pdf"><label class="form-check-label" for="remove-gear-pdf">Remove current PDF</label></div>
                        @endif
                        <input id="gear-pdf-upload" type="file" name="gear_pdf_upload" accept="application/pdf" class="form-control @error('gear_pdf_upload') is-invalid @enderror">
                        @error('gear_pdf_upload')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </section>

            <section class="tab-pane fade trek-tab-pane" id="trek-tab-photos" role="tabpanel" aria-labelledby="trek-tab-photos-button" tabindex="0">
                <div class="row g-4">
                    <x-admin.image name="image" label="Cover image" :url="$trek->image_url" col="col-md-6" />
                    <div class="col-md-6">
                        <label class="form-label">Route map image</label>
                        <x-admin.image name="route_map_upload" label="" :url="$mediaUrl($details['route_map_image'] ?? '')" col="col-12" />
                        <x-admin.field name="detail_route_map_image" label="Or use an image path / HTTPS URL" :value="old('detail_route_map_image', $details['route_map_image'] ?? '')" help="Optional. A route map URL overrides the uploaded file." />
                    </div>
                    <x-admin.field name="detail_elevation_profile" label="Elevation profile (one point per line: Place | altitude in meters)" type="textarea" rows="5" :value="$elevationValue" col="col-md-6" />
                    <div class="col-12 {{ $galleryHasError ? 'is-invalid' : '' }}">
                        <label class="form-label">Photo gallery <span class="text-muted fw-normal">({{ $galleryPaths->count() }}/12)</span></label>
                        @if ($galleryPaths->isNotEmpty())
                            <div class="trek-gallery-grid mb-3">
                                @foreach ($galleryPaths as $path)
                                    <label class="trek-gallery-item" title="Select to remove">
                                        <input class="form-check-input" type="checkbox" name="gallery_remove[]" value="{{ $path }}">
                                        <img src="{{ $mediaUrl($path) }}" alt="" loading="lazy">
                                        <span>Check to remove</span>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                        <input type="file" name="gallery_new[]" accept="image/*" multiple class="form-control {{ $galleryHasError ? 'is-invalid' : '' }}">
                        @foreach ($errors->getBag('default')->getMessages() as $key => $messages)
                            @if (str_starts_with($key, 'gallery_new'))
                                <div class="text-danger small">{{ implode(' ', $messages) }}</div>
                            @endif
                        @endforeach
                        <div class="form-text">Upload up to 12 trek photographs in any common image format, maximum 4 MB each.</div>
                        <x-admin.field name="detail_gallery" label="Or add image paths / HTTPS URLs (one per line)" type="textarea" rows="3" :value="old('detail_gallery', '')" help="Only add paths or URLs not already listed above." />
                    </div>
                </div>
            </section>

            <section class="tab-pane fade trek-tab-pane" id="trek-tab-faqs" role="tabpanel" aria-labelledby="trek-tab-faqs-button" tabindex="0">
                <div class="row g-4">
                    <div class="col-12 {{ $faqsHasError ? 'is-invalid' : '' }}">
                        <div class="d-flex align-items-center justify-content-between gap-3 mb-2">
                            <div><label class="form-label mb-0">Frequently asked questions</label><p class="form-text mb-0">Add trek-specific questions and answers. Leave empty to hide this section.</p></div>
                            <button class="btn btn-sm btn-outline-primary flex-shrink-0" type="button" id="add-faq"><i class="fa-solid fa-plus me-1"></i>Add FAQ</button>
                        </div>
                        <div id="faq-items" class="d-grid gap-3">
                            @foreach ($faqItems as $index => $faq)
                                <div class="gear-group faq-item" data-index="{{ $index }}">
                                    <div class="d-flex justify-content-between align-items-center mb-3"><strong>FAQ {{ $index + 1 }}</strong><button class="btn btn-sm btn-light text-danger" type="button" data-remove-faq><i class="fa-solid fa-trash me-1"></i>Remove</button></div>
                                    <div class="row g-3">
                                        <div class="col-md-5"><label class="form-label">Question</label><input class="form-control" name="detail_faqs[{{ $index }}][question]" value="{{ $faq['question'] ?? '' }}"></div>
                                        <div class="col-md-7"><label class="form-label">Answer</label><textarea class="form-control" rows="3" name="detail_faqs[{{ $index }}][answer]">{{ $faq['answer'] ?? '' }}</textarea></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @if ($faqsHasError)<div class="text-danger small mt-2">Complete both the question and answer for each FAQ.</div>@endif
                    </div>
                </div>
            </section>

            <section class="tab-pane fade trek-tab-pane" id="trek-tab-seo" role="tabpanel" aria-labelledby="trek-tab-seo-button" tabindex="0">
                <div class="row g-4">
                    <x-admin.seo-fields :model="$trek" expanded />
                </div>
            </section>
        </div>
    </div>
</x-admin.form-page>

<template id="why-choose-template">
    <div class="gear-group why-choose-item" data-index="__INDEX__">
        <div class="d-flex justify-content-between align-items-center mb-3"><strong>Reason __NUMBER__</strong><button class="btn btn-sm btn-light text-danger" type="button" data-remove-why-choose><i class="fa-solid fa-trash me-1"></i>Remove</button></div>
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Title</label><input class="form-control" name="detail_why_choose[__INDEX__][title]"></div>
            <div class="col-md-8"><label class="form-label">Description</label><textarea class="form-control" rows="2" name="detail_why_choose[__INDEX__][text]"></textarea></div>
        </div>
    </div>
</template>
<template id="faq-template">
    <div class="gear-group faq-item" data-index="__INDEX__">
        <div class="d-flex justify-content-between align-items-center mb-3"><strong>FAQ __NUMBER__</strong><button class="btn btn-sm btn-light text-danger" type="button" data-remove-faq><i class="fa-solid fa-trash me-1"></i>Remove</button></div>
        <div class="row g-3">
            <div class="col-md-5"><label class="form-label">Question</label><input class="form-control" name="detail_faqs[__INDEX__][question]"></div>
            <div class="col-md-7"><label class="form-label">Answer</label><textarea class="form-control" rows="3" name="detail_faqs[__INDEX__][answer]"></textarea></div>
        </div>
    </div>
</template>
<template id="itinerary-day-template">
    <div class="itinerary-day" data-index="__INDEX__">
        <div class="d-flex justify-content-between align-items-center mb-3"><strong>Day __DAY__</strong><button class="btn btn-sm btn-light text-danger" type="button" data-remove-itinerary-day><i class="fa-solid fa-trash me-1"></i>Remove day</button></div>
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label">Route / title</label><input class="form-control" name="itinerary_days[__INDEX__][title]"></div>
            <div class="col-md-4"><label class="form-label">Altitude (m)</label><input class="form-control" type="number" min="0" max="9000" name="itinerary_days[__INDEX__][altitude]"></div>
            <div class="col-12"><label class="form-label">Day description</label><textarea class="form-control" rows="3" name="itinerary_days[__INDEX__][description]"></textarea></div>
            <div class="col-md-4"><label class="form-label">Walking duration</label><input class="form-control" name="itinerary_days[__INDEX__][duration]"></div>
            <div class="col-md-4"><label class="form-label">Meals</label><input class="form-control" name="itinerary_days[__INDEX__][meals]"></div>
            <div class="col-md-4"><label class="form-label">Accommodation</label><input class="form-control" name="itinerary_days[__INDEX__][accommodation]"></div>
        </div>
    </div>
</template>
<template id="gear-group-template">
    <div class="gear-group" data-index="__INDEX__">
        <div class="d-flex justify-content-between align-items-center mb-3"><strong>Group __DAY__</strong><button class="btn btn-sm btn-light text-danger" type="button" data-remove-gear-group><i class="fa-solid fa-trash me-1"></i>Remove</button></div>
        <div class="row g-3">
            <div class="col-md-5"><label class="form-label">Group name</label><input class="form-control" name="detail_gear_groups[__INDEX__][group]"></div>
            <div class="col-md-3"><label class="form-label">Icon class</label><input class="form-control" name="detail_gear_groups[__INDEX__][icon]" placeholder="fa-shirt"></div>
            <div class="col-md-4"><label class="form-label">Items (one per line)</label><textarea class="form-control" rows="3" name="detail_gear_groups[__INDEX__][items]"></textarea></div>
        </div>
    </div>
</template>
@endsection

@push('scripts')
<script>
    (() => {
        const tabs = document.getElementById('trek-form-tabs');
        const invalidField = document.querySelector('.trek-tab-pane .is-invalid');
        const invalidPane = invalidField?.closest('.trek-tab-pane');
        const invalidTab = invalidPane && tabs.querySelector(`[data-bs-target="#${invalidPane.id}"]`);
        if (invalidTab) bootstrap.Tab.getOrCreateInstance(invalidTab).show();

        const container = document.getElementById('itinerary-days');
        const existingIndexes = [...container.querySelectorAll('.itinerary-day')].map((row) => Number(row.dataset.index));
        let nextIndex = existingIndexes.length ? Math.max(...existingIndexes) + 1 : 0;
        const updateDayLabels = () => container.querySelectorAll('.itinerary-day > div:first-child strong').forEach((label, index) => {
            label.textContent = `Day ${index + 1}`;
        });
        document.getElementById('add-itinerary-day').addEventListener('click', () => {
            const template = document.getElementById('itinerary-day-template');
            const dayIndex = nextIndex++;
            container.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', dayIndex).replace('__DAY__', dayIndex + 1));
            updateDayLabels();
        });
        container.addEventListener('click', (event) => {
            if (event.target.closest('[data-remove-itinerary-day]')) {
                event.target.closest('.itinerary-day')?.remove();
                updateDayLabels();
            }
        });

        const gearContainer = document.getElementById('gear-groups');
        const gearIndexes = [...gearContainer.querySelectorAll('.gear-group')].map((row) => Number(row.dataset.index));
        let nextGearIndex = gearIndexes.length ? Math.max(...gearIndexes) + 1 : 0;
        const updateGearLabels = () => gearContainer.querySelectorAll('.gear-group > div:first-child strong').forEach((label, index) => {
            label.textContent = `Group ${index + 1}`;
        });
        document.getElementById('add-gear-group').addEventListener('click', () => {
            const template = document.getElementById('gear-group-template');
            const index = nextGearIndex++;
            gearContainer.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', index).replace('__DAY__', index + 1));
            updateGearLabels();
        });
        gearContainer.addEventListener('click', (event) => {
            if (event.target.closest('[data-remove-gear-group]')) {
                event.target.closest('.gear-group')?.remove();
                updateGearLabels();
            }
        });

        const whyContainer = document.getElementById('why-choose-items');
        const whyIndexes = [...whyContainer.querySelectorAll('.why-choose-item')].map((row) => Number(row.dataset.index));
        let nextWhyIndex = whyIndexes.length ? Math.max(...whyIndexes) + 1 : 0;
        const updateWhyLabels = () => whyContainer.querySelectorAll('.why-choose-item > div:first-child strong').forEach((label, index) => {
            label.textContent = `Reason ${index + 1}`;
        });
        document.getElementById('add-why-choose').addEventListener('click', () => {
            const index = nextWhyIndex++;
            whyContainer.insertAdjacentHTML('beforeend', document.getElementById('why-choose-template').innerHTML
                .replaceAll('__INDEX__', index).replace('__NUMBER__', index + 1));
            updateWhyLabels();
        });
        whyContainer.addEventListener('click', (event) => {
            if (event.target.closest('[data-remove-why-choose]')) {
                event.target.closest('.why-choose-item')?.remove();
                updateWhyLabels();
            }
        });

        const faqContainer = document.getElementById('faq-items');
        const faqIndexes = [...faqContainer.querySelectorAll('.faq-item')].map((row) => Number(row.dataset.index));
        let nextFaqIndex = faqIndexes.length ? Math.max(...faqIndexes) + 1 : 0;
        const updateFaqLabels = () => faqContainer.querySelectorAll('.faq-item > div:first-child strong').forEach((label, index) => {
            label.textContent = `FAQ ${index + 1}`;
        });
        document.getElementById('add-faq').addEventListener('click', () => {
            const index = nextFaqIndex++;
            faqContainer.insertAdjacentHTML('beforeend', document.getElementById('faq-template').innerHTML
                .replaceAll('__INDEX__', index).replace('__NUMBER__', index + 1));
            updateFaqLabels();
        });
        faqContainer.addEventListener('click', (event) => {
            if (event.target.closest('[data-remove-faq]')) {
                event.target.closest('.faq-item')?.remove();
                updateFaqLabels();
            }
        });
    })();
</script>
@endpush
