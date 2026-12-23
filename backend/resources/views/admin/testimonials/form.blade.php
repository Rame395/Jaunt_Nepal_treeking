@extends('admin.layout')
@section('title', $testimonial->exists ? 'Edit testimonial' : 'Add testimonial')

@section('content')
<x-admin.form-page :action="$testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store')" :model="$testimonial" :back="route('admin.testimonials.index')">
    <x-admin.field name="name" label="Traveler name" :value="$testimonial->name" required col="col-md-4" />
    @if ($testimonial->source === 'website' && $testimonial->email)
        <div class="col-12">
            <div class="alert alert-info py-2 mb-0 small">
                <i class="fa-solid fa-globe me-1"></i> Sent from the website by <a href="mailto:{{ $testimonial->email }}">{{ $testimonial->email }}</a>
                on {{ $testimonial->created_at?->format('d M Y, H:i') }}. Switch on “Show on website” to publish it.
            </div>
        </div>
    @endif
    <x-admin.field name="country" label="Country" :value="$testimonial->country" col="col-md-4" />
    <x-admin.field name="rating" label="Rating" type="select" :value="$testimonial->rating" :options="[5 => '5 stars', 4 => '4 stars', 3 => '3 stars', 2 => '2 stars', 1 => '1 star']" col="col-md-4" />
    <x-admin.field name="trip" label="Trip taken" :value="$testimonial->trip" />
    <x-admin.field name="text" label="Review" type="textarea" :value="$testimonial->text" required />
    <x-admin.field name="is_active" label="Show on website" type="checkbox" :value="$testimonial->is_active" />
</x-admin.form-page>
@endsection
