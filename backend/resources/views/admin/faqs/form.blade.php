@extends('admin.layout')
@section('title', $faq->exists ? 'Edit FAQ' : 'Add FAQ')

@section('content')
<x-admin.form-page :action="$faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store')" :model="$faq" :back="route('admin.faqs.index')">
    <x-admin.field name="question" label="Question" :value="$faq->question" required col="col-md-9" />
    <x-admin.field name="sort_order" label="Order" type="number" min="0" :value="$faq->sort_order" col="col-md-3" />
    <x-admin.field name="answer" label="Answer" type="textarea" rows="8" :value="$faq->answer" required data-rich-editor />
</x-admin.form-page>
@endsection
