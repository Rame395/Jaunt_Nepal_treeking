@props(['model', 'expanded' => false])

<div class="col-12"><details class="border rounded p-3" @if ($expanded) open @endif>
    <summary class="fw-semibold">Search engine metadata (SEO)</summary>
    <div class="row g-3 mt-1">
        <x-admin.field name="meta_title" label="Meta title (max 255 characters)" :value="$model->meta_title" col="col-md-6" />
        <x-admin.field name="meta_description" label="Meta description (max 320 characters)" type="textarea" rows="2" :value="$model->meta_description" />
        <div class="col-12 form-text">Leave blank to use a title and description generated from the page content.</div>
    </div>
</details></div>
