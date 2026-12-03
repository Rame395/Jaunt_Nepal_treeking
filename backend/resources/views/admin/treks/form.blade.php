@extends('admin.layout')
@section('title', $trek->exists ? 'Edit trek' : 'Add trek')

@php
    $details = $trek->details ?? [];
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
    $faqValue = old('detail_faqs', collect($details['faqs'] ?? [])
        ->filter(fn ($faq) => is_array($faq))
        ->map(fn ($faq) => ($faq['question'] ?? '').' | '.($faq['answer'] ?? ''))->implode(PHP_EOL));
@endphp

@push('head')
<style>
    .trek-section-toggle { display: flex; width: 100%; align-items: center; justify-content: space-between; padding: 16px 20px; border: 0; color: var(--ink); background: transparent; font-size: 1rem; font-weight: 700; text-align: left; }
    .trek-section-toggle span { display: flex; align-items: center; gap: 10px; }
    .trek-section-toggle .fa-chevron-down { color: var(--muted); transition: transform .18s ease; }
    .trek-section-toggle[aria-expanded="false"] .fa-chevron-down { transform: rotate(-90deg); }
</style>
@endpush

@section('content')
<x-admin.form-page :action="$trek->exists ? route('admin.treks.update', $trek) : route('admin.treks.store')" :model="$trek" :back="route('admin.treks.index')" files>
    <div class="col-12"><div class="panel"><div class="panel-head p-0"><button class="trek-section-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#trip-basics-body" aria-expanded="true"><span><i class="fa-solid fa-mountain-sun"></i>Trip basics</span><i class="fa-solid fa-chevron-down"></i></button></div><div class="panel-body collapse show" id="trip-basics-body"><div class="row g-3">
        <x-admin.field name="name" label="Trek name" :value="$trek->name" required col="col-md-8" />
        <x-admin.field name="slug" label="URL slug" :value="$trek->slug" col="col-md-4" help="Leave empty to generate from the trek name." />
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
        <x-admin.field name="difficulty" label="Difficulty" type="select" :value="$trek->difficulty" :options="array_combine(\App\Models\Trek::DIFFICULTIES, \App\Models\Trek::DIFFICULTIES)" col="col-md-4" />
        <x-admin.field name="days" label="Duration (days)" type="number" min="1" :value="$trek->days" required col="col-md-3" />
        <x-admin.field name="altitude" label="Maximum altitude (m)" type="number" min="0" :value="$trek->altitude" col="col-md-3" />
        <x-admin.field name="price" label="Group price per person (USD)" type="number" step="0.01" min="0" :value="$trek->price" required col="col-md-3" />
        <x-admin.field name="season" label="Best season" :value="$trek->season" col="col-md-3" placeholder="Mar–May, Sep–Nov" />
        <x-admin.field name="summary" label="Short summary" type="textarea" rows="2" :value="$trek->summary" />
        <x-admin.field name="description" label="Full trek overview" type="textarea" rows="10" :value="$trek->description" data-rich-editor col="col-12"
            help="Use the rich-text editor for the full overview, including headings, tables, links, and images." />
    </div></div></div></div>

    <div class="col-12"><div class="panel"><div class="panel-head p-0"><button class="trek-section-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#itinerary-body" aria-expanded="false"><span><i class="fa-solid fa-route"></i>Day-by-day itinerary</span><i class="fa-solid fa-chevron-down"></i></button><button class="btn btn-sm btn-outline-primary me-3" type="button" id="add-itinerary-day"><i class="fa-solid fa-plus me-1"></i>Add day</button></div><div class="panel-body collapse" id="itinerary-body">
        <p class="text-secondary small">Add the confirmed route for each day. Leave optional details blank if they are not confirmed.</p>
        <div id="itinerary-days" class="d-grid gap-3">
            @foreach ($itineraryDays as $index => $day)
                <div class="settings-row itinerary-day" data-index="{{ $index }}">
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
    </div></div></div>

    <div class="col-12"><div class="panel"><div class="panel-head p-0"><button class="trek-section-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#route-details-body" aria-expanded="false"><span><i class="fa-solid fa-map-location-dot"></i>Route highlights and planning</span><i class="fa-solid fa-chevron-down"></i></button></div><div class="panel-body collapse" id="route-details-body"><div class="row g-3">
        <x-admin.field name="detail_introduction" label="Short route introduction" type="textarea" rows="3" :value="old('detail_introduction', $details['introduction'] ?? '')" col="col-md-6" />
        <x-admin.field name="detail_main_attraction" label="Main attraction" type="textarea" rows="3" :value="old('detail_main_attraction', $details['main_attraction'] ?? '')" col="col-md-6" />
        <x-admin.field name="detail_highlights" label="Route highlights (one per line)" type="textarea" rows="6" :value="$lineValue('highlights')" col="col-md-6" />
        <x-admin.field name="detail_why_choose" label="Why choose this trek? (one per line)" type="textarea" rows="6" :value="$lineValue('why_choose')" col="col-md-6" />
        <x-admin.field name="detail_best_time" label="Seasonal advice" type="textarea" rows="3" :value="old('detail_best_time', $details['best_time'] ?? '')" col="col-md-6" />
        <x-admin.field name="detail_walking_hours" label="Typical walking hours" :value="old('detail_walking_hours', $details['walking_hours'] ?? '')" col="col-md-3" />
        <x-admin.field name="detail_group_size" label="Group size" :value="old('detail_group_size', $details['group_size'] ?? '')" col="col-md-3" />
        <x-admin.field name="detail_terrain" label="Terrain and trail conditions" type="textarea" rows="3" :value="old('detail_terrain', $details['terrain'] ?? '')" col="col-md-6" />
        <x-admin.field name="detail_fitness" label="Fitness preparation" type="textarea" rows="3" :value="old('detail_fitness', $details['fitness'] ?? '')" col="col-md-6" />
        <x-admin.field name="detail_private_price" label="Private price per person (USD)" type="number" step="0.01" min="0" :value="old('detail_private_price', $details['private_price'] ?? '')" col="col-md-4" />
        <x-admin.field name="detail_route_map_image" label="Route map image path or HTTPS URL" :value="old('detail_route_map_image', $details['route_map_image'] ?? '')" col="col-md-8" />
        <x-admin.field name="detail_elevation_profile" label="Elevation profile (one point per line: Place | altitude in meters)" type="textarea" rows="5" :value="$elevationValue" col="col-md-6" />
        <x-admin.field name="detail_permits" label="Permits and fees (one per line)" type="textarea" rows="5" :value="$lineValue('permits')" col="col-md-6" />
    </div></div></div></div>

    <div class="col-12"><div class="panel"><div class="panel-head p-0"><button class="trek-section-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#package-safety-body" aria-expanded="false"><span><i class="fa-solid fa-shield-heart"></i>Package details and safety</span><i class="fa-solid fa-chevron-down"></i></button></div><div class="panel-body collapse" id="package-safety-body"><div class="row g-3">
        <x-admin.field name="detail_kathmandu_accommodation" label="Kathmandu accommodation" type="textarea" rows="3" :value="old('detail_kathmandu_accommodation', $details['kathmandu_accommodation'] ?? '')" col="col-md-6" />
        <x-admin.field name="detail_accommodation" label="Trekking accommodation" type="textarea" rows="3" :value="old('detail_accommodation', $details['accommodation'] ?? '')" col="col-md-6" />
        <x-admin.field name="detail_meals" label="Food and meals" type="textarea" rows="3" :value="old('detail_meals', $details['meals'] ?? '')" col="col-md-6" />
        <x-admin.field name="detail_transportation" label="Transportation" type="textarea" rows="3" :value="old('detail_transportation', $details['transportation'] ?? '')" col="col-md-6" />
        <x-admin.field name="detail_packing_list" label="Packing list (one item per line)" type="textarea" rows="5" :value="$lineValue('packing_list')" col="col-md-6" />
        <x-admin.field name="detail_altitude_sickness" label="Altitude sickness guidance" type="textarea" rows="5" :value="old('detail_altitude_sickness', $details['altitude_sickness'] ?? '')" col="col-md-6" />
        <x-admin.field name="detail_safety" label="Safety and emergency arrangements" type="textarea" rows="5" :value="old('detail_safety', $details['safety'] ?? '')" col="col-md-6" />
        <x-admin.field name="detail_faqs" label="Trek FAQs (one per line: Question | Answer)" type="textarea" rows="6" :value="$faqValue" col="col-md-6" />
        <x-admin.field name="detail_gallery" label="Gallery image paths or HTTPS URLs (one per line)" type="textarea" rows="4" :value="$lineValue('gallery')" col="col-md-12" />
    </div></div></div></div>

    <div class="col-12"><div class="panel"><div class="panel-head p-0"><button class="trek-section-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#inclusions-media-body" aria-expanded="false"><span><i class="fa-solid fa-box-open"></i>Package inclusions and media</span><i class="fa-solid fa-chevron-down"></i></button></div><div class="panel-body collapse" id="inclusions-media-body"><div class="row g-3">
        <x-admin.field name="includes" label="What's included (one item per line)" type="textarea" rows="5" :value="implode(PHP_EOL, $trek->includes ?? [])" col="col-md-6" />
        <x-admin.field name="excludes" label="Not included (one item per line)" type="textarea" rows="5" :value="implode(PHP_EOL, $trek->excludes ?? [])" col="col-md-6" />
        <x-admin.image name="image" label="Cover image" :url="$trek->image_url" col="col-md-6" />
        <div class="col-md-6">
            <x-admin.field name="is_active" label="Show on website" type="checkbox" :value="$trek->is_active" />
            <x-admin.field name="is_featured" label="Feature on home page" type="checkbox" :value="$trek->is_featured" />
        </div>
    </div></div></div></div>

    <div class="col-12"><div class="panel"><div class="panel-head p-0"><button class="trek-section-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#search-metadata-body" aria-expanded="false"><span><i class="fa-solid fa-magnifying-glass"></i>Search metadata</span><i class="fa-solid fa-chevron-down"></i></button></div><div class="panel-body collapse" id="search-metadata-body"><div class="row g-3">
        <x-admin.seo-fields :model="$trek" />
    </div></div></div></div>
</x-admin.form-page>

<template id="itinerary-day-template">
    <div class="settings-row itinerary-day" data-index="__INDEX__">
        <div class="d-flex justify-content-between align-items-center mb-3"><strong>New itinerary day</strong><button class="btn btn-sm btn-light text-danger" type="button" data-remove-itinerary-day><i class="fa-solid fa-trash me-1"></i>Remove day</button></div>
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
@endsection

@push('scripts')
<script>
    (() => {
        const container = document.getElementById('itinerary-days');
        const existingIndexes = [...container.querySelectorAll('.itinerary-day')].map((row) => Number(row.dataset.index));
        let nextIndex = existingIndexes.length ? Math.max(...existingIndexes) + 1 : 0;
        const updateDayLabels = () => container.querySelectorAll('.itinerary-day > div:first-child strong').forEach((label, index) => {
            label.textContent = `Day ${index + 1}`;
        });
        document.getElementById('add-itinerary-day').addEventListener('click', () => {
            const template = document.getElementById('itinerary-day-template');
            container.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', nextIndex++));
            updateDayLabels();
        });
        container.addEventListener('click', (event) => {
            if (event.target.closest('[data-remove-itinerary-day]')) {
                event.target.closest('.itinerary-day')?.remove();
                updateDayLabels();
            }
        });
        const invalidField = document.querySelector('.is-invalid');
        const invalidSection = invalidField?.closest('.collapse:not(.show)');
        if (invalidSection) bootstrap.Collapse.getOrCreateInstance(invalidSection, { toggle: false }).show();
    })();
</script>
@endpush
