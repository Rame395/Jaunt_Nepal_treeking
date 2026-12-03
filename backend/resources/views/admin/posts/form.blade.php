@extends('admin.layout')
@section('title', $post->exists ? 'Edit post' : 'New post')

@section('content')
<x-admin.form-page :action="$post->exists ? route('admin.posts.update', $post) : route('admin.posts.store')" :model="$post" :back="route('admin.posts.index')" files>
    <x-admin.field name="title" label="Title" :value="$post->title" required col="col-md-8" />
    <x-admin.field name="category" label="Category" :value="$post->category" required col="col-md-4" placeholder="Trekking" />
    <x-admin.field name="excerpt" label="Excerpt (shown on cards)" type="textarea" rows="2" :value="$post->excerpt" />
    <x-admin.field name="body" label="Full article" type="textarea" rows="16" :value="$post->body" data-rich-editor
        help="Add headings, formatted text, links, images, lists, and tables with the editor." />
    <x-admin.field name="published_at" label="Publish date" type="date" :value="$post->published_at?->format('Y-m-d')" col="col-md-4" />
    <div class="col-md-8"><x-admin.field name="is_published" label="Published (visible on website)" type="checkbox" :value="$post->is_published" /></div>
    <x-admin.image name="image" label="Cover image" :url="$post->image_url" col="col-md-6" />
    <x-admin.seo-fields :model="$post" />
</x-admin.form-page>
@endsection
