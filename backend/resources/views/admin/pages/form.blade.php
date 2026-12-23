@extends('admin.layout')
@section('title', $page->exists ? 'Edit page: '.$page->title : 'Add page')

@php
    $tpl = old('template', $page->template ?: 'standard');
    $sec = $page->sections ?? [];
@endphp

@section('content')
<x-admin.form-page
    :action="$page->exists ? route('admin.pages.update', $page) : route('admin.pages.store')"
    :model="$page"
    :back="route('admin.pages.index')"
    :files="true"
>
    {{-- Core page fields --}}
    <x-admin.field name="title" label="Page title" :value="$page->title" required col="col-md-5" placeholder="e.g. Our Vision" />
    <x-admin.field name="slug" label="URL slug (top-level /slug)" :value="$page->slug" col="col-md-4" help="Shown at /slug (not under /about/)." />
    <x-admin.field name="sort_order" label="Order" type="number" min="0" :value="$page->sort_order ?? 0" col="col-md-3" />

    <div class="col-md-4">
        <label class="form-label fw-semibold" for="f-template">Page layout template</label>
        <select name="template" id="f-template" class="form-select">
            @foreach ($templates as $key => $label)
                <option value="{{ $key }}" @selected($tpl === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <div class="form-text">After changing the template, save once to load its fields with default content.</div>
    </div>
    <x-admin.field name="eyebrow" label="Hero eyebrow" :value="$page->eyebrow" col="col-md-5" placeholder="e.g. OUR VISION" />
    <div class="col-md-3 d-flex align-items-end pb-2">
        <div class="form-check form-switch">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input" type="checkbox" role="switch" id="f-is_active" name="is_active" value="1" @checked(old('is_active', $page->exists ? $page->is_active : true))>
            <label class="form-check-label fw-semibold" for="f-is_active">Published (visible on site)</label>
        </div>
    </div>

    <x-admin.field name="menu_group" label="Show in header menu" type="select" :options="\App\Models\Page::MENU_GROUPS" :value="$page->menu_group ?? 'none'" col="col-md-4" help="Adds this page to a header dropdown automatically." />
    <div class="col-md-8 d-flex align-items-end">
        @if ($page->exists)
            <a href="{{ rtrim(config('frontend.url'), '/') }}/{{ $page->slug }}" target="_blank" class="btn btn-sm btn-outline-secondary mb-1">
                <i class="fa-solid fa-eye me-1"></i>Preview /{{ $page->slug }}
            </a>
        @endif
    </div>

    <x-admin.field name="lead" label="Hero subtitle / lead text" type="textarea" rows="2" :value="$page->lead" col="col-12" />
    <x-admin.image name="image" label="Hero banner background image" :url="$page->image_url" col="col-12" />

    {{-- ==================== TEMPLATE: OUR VISION ==================== --}}
    @if ($tpl === 'our-vision')
        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light fw-semibold">1. Editorial Story Section</div>
                <div class="card-body row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Section kicker</label>
                        <input type="text" name="sec[story_kicker]" class="form-control" value="{{ $sec['story_kicker'] ?? '' }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Story heading</label>
                        <input type="text" name="sec[story_heading]" class="form-control" value="{{ $sec['story_heading'] ?? '' }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Story paragraphs (one paragraph per line)</label>
                        <textarea name="sec[story_paragraphs]" rows="4" class="form-control">{{ implode("\n", $sec['story_paragraphs'] ?? []) }}</textarea>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Highlight quote</label>
                        <textarea name="sec[quote]" rows="2" class="form-control">{{ $sec['quote'] ?? '' }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Photo badge label</label>
                        <input type="text" name="sec[badge_text]" class="form-control" value="{{ $sec['badge_text'] ?? '' }}">
                    </div>
                    <x-admin.image name="story_image" label="Story side photo (optional — defaults to hero image)" :url="!empty($sec['story_image']) ? \App\Models\Page::imageUrlFor($sec['story_image']) : null" col="col-12" />
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">2. Vision Pillars</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-add-row="vision-pillars">+ Add pillar</button>
                </div>
                <div class="card-body row g-3">
                    <div class="col-md-4"><label class="form-label">Kicker</label><input type="text" name="sec[pillars_kicker]" class="form-control" value="{{ $sec['pillars_kicker'] ?? '' }}"></div>
                    <div class="col-md-8"><label class="form-label">Heading</label><input type="text" name="sec[pillars_heading]" class="form-control" value="{{ $sec['pillars_heading'] ?? '' }}"></div>
                    <div class="col-12"><label class="form-label">Intro text</label><input type="text" name="sec[pillars_lead]" class="form-control" value="{{ $sec['pillars_lead'] ?? '' }}"></div>
                    <div class="col-12" id="vision-pillars">
                        @foreach (($sec['pillars'] ?? [['icon' => 'fa-compass', 'title' => '', 'text' => '']]) as $i => $row)
                            <div class="row g-2 align-items-start border rounded p-2 mb-2 bg-white" data-row>
                                <div class="col-md-3"><input type="text" name="sec[pillars][{{ $i }}][icon]" class="form-control form-control-sm" value="{{ $row['icon'] ?? '' }}" placeholder="fa-compass"></div>
                                <div class="col-md-4"><input type="text" name="sec[pillars][{{ $i }}][title]" class="form-control form-control-sm" value="{{ $row['title'] ?? '' }}" placeholder="Pillar title"></div>
                                <div class="col-md-4"><textarea name="sec[pillars][{{ $i }}][text]" rows="2" class="form-control form-control-sm" placeholder="Description">{{ $row['text'] ?? '' }}</textarea></div>
                                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-remove-row>&times;</button></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ==================== TEMPLATE: LEGAL DOCUMENTS ==================== --}}
    @if ($tpl === 'legal-documents')
        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">1. Trust Highlights Strip</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-add-row="legal-highlights">+ Add highlight</button>
                </div>
                <div class="card-body" id="legal-highlights">
                    @foreach (($sec['highlights'] ?? [['icon' => 'fa-certificate', 'title' => '', 'text' => '']]) as $i => $row)
                        <div class="row g-2 align-items-start border rounded p-2 mb-2 bg-white" data-row>
                            <div class="col-md-3"><input type="text" name="sec[highlights][{{ $i }}][icon]" class="form-control form-control-sm" value="{{ $row['icon'] ?? '' }}" placeholder="fa-certificate"></div>
                            <div class="col-md-4"><input type="text" name="sec[highlights][{{ $i }}][title]" class="form-control form-control-sm" value="{{ $row['title'] ?? '' }}" placeholder="Title"></div>
                            <div class="col-md-4"><input type="text" name="sec[highlights][{{ $i }}][text]" class="form-control form-control-sm" value="{{ $row['text'] ?? '' }}" placeholder="Short note"></div>
                            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-remove-row>&times;</button></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">2. Official Licences &amp; Documents (with optional PDF upload)</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-add-row="legal-docs">+ Add document</button>
                </div>
                <div class="card-body row g-3">
                    <div class="col-md-4"><label class="form-label">Kicker</label><input type="text" name="sec[docs_kicker]" class="form-control" value="{{ $sec['docs_kicker'] ?? '' }}"></div>
                    <div class="col-md-8"><label class="form-label">Heading</label><input type="text" name="sec[docs_heading]" class="form-control" value="{{ $sec['docs_heading'] ?? '' }}"></div>
                    <div class="col-12"><label class="form-label">Intro text</label><input type="text" name="sec[docs_lead]" class="form-control" value="{{ $sec['docs_lead'] ?? '' }}"></div>
                    <div class="col-12" id="legal-docs">
                        @foreach (($sec['documents'] ?? [['tag' => '', 'icon' => 'fa-file-contract', 'title' => '', 'note' => '', 'file' => null]]) as $i => $row)
                            <div class="row g-2 align-items-start border rounded p-3 mb-2 bg-white" data-row>
                                <div class="col-md-3"><input type="text" name="sec[documents][{{ $i }}][tag]" class="form-control form-control-sm" value="{{ $row['tag'] ?? '' }}" placeholder="Category tag"></div>
                                <div class="col-md-2"><input type="text" name="sec[documents][{{ $i }}][icon]" class="form-control form-control-sm" value="{{ $row['icon'] ?? 'fa-file-contract' }}" placeholder="fa-file-contract"></div>
                                <div class="col-md-6"><input type="text" name="sec[documents][{{ $i }}][title]" class="form-control form-control-sm" value="{{ $row['title'] ?? '' }}" placeholder="Document title"></div>
                                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-remove-row>&times;</button></div>
                                <div class="col-md-7"><textarea name="sec[documents][{{ $i }}][note]" rows="2" class="form-control form-control-sm" placeholder="Description">{{ $row['note'] ?? '' }}</textarea></div>
                                <div class="col-md-5">
                                    <input type="hidden" name="sec[documents][{{ $i }}][existing_file]" value="{{ $row['file'] ?? '' }}">
                                    <input type="file" name="doc_files[{{ $i }}]" accept=".pdf,image/*" class="form-control form-control-sm">
                                    @if (!empty($row['file']))
                                        <div class="small mt-1 d-flex align-items-center gap-2">
                                            <a href="{{ \App\Models\Page::imageUrlFor($row['file']) }}" target="_blank">View uploaded file</a>
                                            <label class="text-danger mb-0"><input type="checkbox" name="sec[documents][{{ $i }}][remove_file]" value="1"> Remove</label>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ==================== TEMPLATE: WHY JAUNT NEPAL ==================== --}}
    @if ($tpl === 'why-jaunt-nepal')
        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">1. Top Promise Strip</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-add-row="why-promises">+ Add promise</button>
                </div>
                <div class="card-body" id="why-promises">
                    @foreach (($sec['promises'] ?? [['icon' => 'fa-comments', 'title' => '', 'text' => '']]) as $i => $row)
                        <div class="row g-2 align-items-start border rounded p-2 mb-2 bg-white" data-row>
                            <div class="col-md-3"><input type="text" name="sec[promises][{{ $i }}][icon]" class="form-control form-control-sm" value="{{ $row['icon'] ?? '' }}" placeholder="fa-comments"></div>
                            <div class="col-md-4"><input type="text" name="sec[promises][{{ $i }}][title]" class="form-control form-control-sm" value="{{ $row['title'] ?? '' }}" placeholder="Title"></div>
                            <div class="col-md-4"><input type="text" name="sec[promises][{{ $i }}][text]" class="form-control form-control-sm" value="{{ $row['text'] ?? '' }}" placeholder="Short note"></div>
                            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-remove-row>&times;</button></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">2. Key Differentiators</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-add-row="why-reasons">+ Add reason</button>
                </div>
                <div class="card-body row g-3">
                    <div class="col-md-4"><label class="form-label">Kicker</label><input type="text" name="sec[reasons_kicker]" class="form-control" value="{{ $sec['reasons_kicker'] ?? '' }}"></div>
                    <div class="col-md-8"><label class="form-label">Heading</label><input type="text" name="sec[reasons_heading]" class="form-control" value="{{ $sec['reasons_heading'] ?? '' }}"></div>
                    <div class="col-12"><label class="form-label">Intro text</label><input type="text" name="sec[reasons_lead]" class="form-control" value="{{ $sec['reasons_lead'] ?? '' }}"></div>
                    <div class="col-12" id="why-reasons">
                        @foreach (($sec['reasons'] ?? [['icon' => 'fa-headset', 'title' => '', 'text' => '']]) as $i => $row)
                            <div class="row g-2 align-items-start border rounded p-2 mb-2 bg-white" data-row>
                                <div class="col-md-3"><input type="text" name="sec[reasons][{{ $i }}][icon]" class="form-control form-control-sm" value="{{ $row['icon'] ?? '' }}" placeholder="fa-headset"></div>
                                <div class="col-md-4"><input type="text" name="sec[reasons][{{ $i }}][title]" class="form-control form-control-sm" value="{{ $row['title'] ?? '' }}" placeholder="Title"></div>
                                <div class="col-md-4"><textarea name="sec[reasons][{{ $i }}][text]" rows="2" class="form-control form-control-sm" placeholder="Description">{{ $row['text'] ?? '' }}</textarea></div>
                                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-remove-row>&times;</button></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light fw-semibold">3. Side-by-Side Comparison</div>
                <div class="card-body row g-3">
                    <div class="col-12"><label class="form-label">Comparison heading</label><input type="text" name="sec[compare_heading]" class="form-control" value="{{ $sec['compare_heading'] ?? '' }}"></div>
                    <div class="col-md-6">
                        <label class="form-label">With Jaunt Nepal (one point per line)</label>
                        <textarea name="sec[our_way]" rows="6" class="form-control">{{ implode("\n", $sec['our_way'] ?? []) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Typical Volume Agencies (one point per line)</label>
                        <textarea name="sec[other_way]" rows="6" class="form-control">{{ implode("\n", $sec['other_way'] ?? []) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ==================== TEMPLATE: RESPONSIBLE TRAVEL ==================== --}}
    @if ($tpl === 'responsible-travel')
        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">1. Commitment Pillars</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-add-row="resp-pillars">+ Add pillar</button>
                </div>
                <div class="card-body row g-3">
                    <div class="col-md-4"><label class="form-label">Kicker</label><input type="text" name="sec[pillars_kicker]" class="form-control" value="{{ $sec['pillars_kicker'] ?? '' }}"></div>
                    <div class="col-md-8"><label class="form-label">Heading</label><input type="text" name="sec[pillars_heading]" class="form-control" value="{{ $sec['pillars_heading'] ?? '' }}"></div>
                    <div class="col-12"><label class="form-label">Intro text</label><input type="text" name="sec[pillars_lead]" class="form-control" value="{{ $sec['pillars_lead'] ?? '' }}"></div>
                    <div class="col-12" id="resp-pillars">
                        @foreach (($sec['pillars'] ?? [['icon' => 'fa-leaf', 'title' => '', 'items' => []]]) as $i => $row)
                            <div class="row g-2 align-items-start border rounded p-2 mb-2 bg-white" data-row>
                                <div class="col-md-3"><input type="text" name="sec[pillars][{{ $i }}][icon]" class="form-control form-control-sm" value="{{ $row['icon'] ?? '' }}" placeholder="fa-leaf"></div>
                                <div class="col-md-3"><input type="text" name="sec[pillars][{{ $i }}][title]" class="form-control form-control-sm" value="{{ $row['title'] ?? '' }}" placeholder="Pillar title"></div>
                                <div class="col-md-5"><textarea name="sec[pillars][{{ $i }}][items]" rows="3" class="form-control form-control-sm" placeholder="Bullet points (one per line)">{{ implode("\n", $row['items'] ?? []) }}</textarea></div>
                                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-remove-row>&times;</button></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">2. Traveller Etiquette Tips</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-add-row="resp-etiquette">+ Add tip</button>
                </div>
                <div class="card-body row g-3">
                    <div class="col-md-4"><label class="form-label">Kicker</label><input type="text" name="sec[etiquette_kicker]" class="form-control" value="{{ $sec['etiquette_kicker'] ?? '' }}"></div>
                    <div class="col-md-8"><label class="form-label">Heading</label><input type="text" name="sec[etiquette_heading]" class="form-control" value="{{ $sec['etiquette_heading'] ?? '' }}"></div>
                    <div class="col-12"><label class="form-label">Intro text</label><input type="text" name="sec[etiquette_lead]" class="form-control" value="{{ $sec['etiquette_lead'] ?? '' }}"></div>
                    <div class="col-12" id="resp-etiquette">
                        @foreach (($sec['etiquette'] ?? [['icon' => 'fa-bottle-water', 'title' => '', 'text' => '']]) as $i => $row)
                            <div class="row g-2 align-items-start border rounded p-2 mb-2 bg-white" data-row>
                                <div class="col-md-3"><input type="text" name="sec[etiquette][{{ $i }}][icon]" class="form-control form-control-sm" value="{{ $row['icon'] ?? '' }}" placeholder="fa-bottle-water"></div>
                                <div class="col-md-4"><input type="text" name="sec[etiquette][{{ $i }}][title]" class="form-control form-control-sm" value="{{ $row['title'] ?? '' }}" placeholder="Title"></div>
                                <div class="col-md-4"><input type="text" name="sec[etiquette][{{ $i }}][text]" class="form-control form-control-sm" value="{{ $row['text'] ?? '' }}" placeholder="Short tip"></div>
                                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-remove-row>&times;</button></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ==================== TEMPLATE: TERMS AND CONDITIONS ==================== --}}
    @if ($tpl === 'terms-and-conditions')
        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">1. Key Summary Cards</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-add-row="terms-highlights">+ Add summary</button>
                </div>
                <div class="card-body" id="terms-highlights">
                    @foreach (($sec['highlights'] ?? [['icon' => 'fa-file-signature', 'title' => '', 'text' => '']]) as $i => $row)
                        <div class="row g-2 align-items-start border rounded p-2 mb-2 bg-white" data-row>
                            <div class="col-md-3"><input type="text" name="sec[highlights][{{ $i }}][icon]" class="form-control form-control-sm" value="{{ $row['icon'] ?? '' }}" placeholder="fa-file-signature"></div>
                            <div class="col-md-4"><input type="text" name="sec[highlights][{{ $i }}][title]" class="form-control form-control-sm" value="{{ $row['title'] ?? '' }}" placeholder="Title"></div>
                            <div class="col-md-4"><input type="text" name="sec[highlights][{{ $i }}][text]" class="form-control form-control-sm" value="{{ $row['text'] ?? '' }}" placeholder="Summary"></div>
                            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-remove-row>&times;</button></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">2. Numbered Clauses</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-add-row="terms-clauses">+ Add clause</button>
                </div>
                <div class="card-body" id="terms-clauses">
                    @foreach (($sec['clauses'] ?? [['title' => '', 'body' => '']]) as $i => $row)
                        <div class="row g-2 align-items-start border rounded p-2 mb-2 bg-white" data-row>
                            <div class="col-md-4"><input type="text" name="sec[clauses][{{ $i }}][title]" class="form-control form-control-sm" value="{{ $row['title'] ?? '' }}" placeholder="Clause title"></div>
                            <div class="col-md-7"><textarea name="sec[clauses][{{ $i }}][body]" rows="3" class="form-control form-control-sm" placeholder="Clause text">{{ $row['body'] ?? '' }}</textarea></div>
                            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-remove-row>&times;</button></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- ==================== TEMPLATE: PAYMENT PROCEDURE ==================== --}}
    @if ($tpl === 'payment-procedure')
        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">1. Step-by-Step Booking Timeline</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-add-row="pay-steps">+ Add step</button>
                </div>
                <div class="card-body row g-3">
                    <div class="col-md-4"><label class="form-label">Kicker</label><input type="text" name="sec[steps_kicker]" class="form-control" value="{{ $sec['steps_kicker'] ?? '' }}"></div>
                    <div class="col-md-8"><label class="form-label">Heading</label><input type="text" name="sec[steps_heading]" class="form-control" value="{{ $sec['steps_heading'] ?? '' }}"></div>
                    <div class="col-12"><label class="form-label">Intro text</label><input type="text" name="sec[steps_lead]" class="form-control" value="{{ $sec['steps_lead'] ?? '' }}"></div>
                    <div class="col-12" id="pay-steps">
                        @foreach (($sec['steps'] ?? [['title' => '', 'text' => '']]) as $i => $row)
                            <div class="row g-2 align-items-start border rounded p-2 mb-2 bg-white" data-row>
                                <div class="col-md-4"><input type="text" name="sec[steps][{{ $i }}][title]" class="form-control form-control-sm" value="{{ $row['title'] ?? '' }}" placeholder="Step title"></div>
                                <div class="col-md-7"><textarea name="sec[steps][{{ $i }}][text]" rows="2" class="form-control form-control-sm" placeholder="Step description">{{ $row['text'] ?? '' }}</textarea></div>
                                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-remove-row>&times;</button></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">2. Accepted Payment Methods</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-add-row="pay-methods">+ Add method</button>
                </div>
                <div class="card-body row g-3">
                    <div class="col-md-4"><label class="form-label">Kicker</label><input type="text" name="sec[methods_kicker]" class="form-control" value="{{ $sec['methods_kicker'] ?? '' }}"></div>
                    <div class="col-md-8"><label class="form-label">Heading</label><input type="text" name="sec[methods_heading]" class="form-control" value="{{ $sec['methods_heading'] ?? '' }}"></div>
                    <div class="col-12"><label class="form-label">Intro text</label><input type="text" name="sec[methods_lead]" class="form-control" value="{{ $sec['methods_lead'] ?? '' }}"></div>
                    <div class="col-12" id="pay-methods">
                        @foreach (($sec['methods'] ?? [['icon' => 'fa-credit-card', 'badge' => '', 'title' => '', 'text' => '']]) as $i => $row)
                            <div class="row g-2 align-items-start border rounded p-2 mb-2 bg-white" data-row>
                                <div class="col-md-2"><input type="text" name="sec[methods][{{ $i }}][icon]" class="form-control form-control-sm" value="{{ $row['icon'] ?? '' }}" placeholder="fa-credit-card"></div>
                                <div class="col-md-3"><input type="text" name="sec[methods][{{ $i }}][badge]" class="form-control form-control-sm" value="{{ $row['badge'] ?? '' }}" placeholder="Badge label"></div>
                                <div class="col-md-3"><input type="text" name="sec[methods][{{ $i }}][title]" class="form-control form-control-sm" value="{{ $row['title'] ?? '' }}" placeholder="Method title"></div>
                                <div class="col-md-3"><textarea name="sec[methods][{{ $i }}][text]" rows="2" class="form-control form-control-sm" placeholder="Details">{{ $row['text'] ?? '' }}</textarea></div>
                                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-remove-row>&times;</button></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light fw-semibold">3. Security Notes &amp; Refunds</div>
                <div class="card-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Good to Know notes (one per line)</label>
                        <textarea name="sec[good_to_know]" rows="5" class="form-control">{{ implode("\n", $sec['good_to_know'] ?? []) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Refunds card heading</label>
                        <input type="text" name="sec[refunds_heading]" class="form-control mb-2" value="{{ $sec['refunds_heading'] ?? '' }}">
                        <label class="form-label">Refunds policy text</label>
                        <textarea name="sec[refunds_text]" rows="3" class="form-control">{{ $sec['refunds_text'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ==================== TEMPLATE: PRIVACY POLICY ==================== --}}
    @if ($tpl === 'privacy-policy')
        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">1. Privacy Commitments Strip</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-add-row="priv-commitments">+ Add commitment</button>
                </div>
                <div class="card-body" id="priv-commitments">
                    @foreach (($sec['commitments'] ?? [['icon' => 'fa-user-lock', 'title' => '', 'text' => '']]) as $i => $row)
                        <div class="row g-2 align-items-start border rounded p-2 mb-2 bg-white" data-row>
                            <div class="col-md-3"><input type="text" name="sec[commitments][{{ $i }}][icon]" class="form-control form-control-sm" value="{{ $row['icon'] ?? '' }}" placeholder="fa-user-lock"></div>
                            <div class="col-md-4"><input type="text" name="sec[commitments][{{ $i }}][title]" class="form-control form-control-sm" value="{{ $row['title'] ?? '' }}" placeholder="Title"></div>
                            <div class="col-md-4"><input type="text" name="sec[commitments][{{ $i }}][text]" class="form-control form-control-sm" value="{{ $row['text'] ?? '' }}" placeholder="Summary"></div>
                            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-remove-row>&times;</button></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">2. Privacy Policy Sections</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-add-row="priv-sections">+ Add section</button>
                </div>
                <div class="card-body" id="priv-sections">
                    @foreach (($sec['policy_sections'] ?? [['title' => '', 'body' => '', 'list' => []]]) as $i => $row)
                        <div class="row g-2 align-items-start border rounded p-2 mb-2 bg-white" data-row>
                            <div class="col-md-3"><input type="text" name="sec[policy_sections][{{ $i }}][title]" class="form-control form-control-sm" value="{{ $row['title'] ?? '' }}" placeholder="Section title"></div>
                            <div class="col-md-4"><textarea name="sec[policy_sections][{{ $i }}][body]" rows="3" class="form-control form-control-sm" placeholder="Paragraph text">{{ $row['body'] ?? '' }}</textarea></div>
                            <div class="col-md-4"><textarea name="sec[policy_sections][{{ $i }}][list]" rows="3" class="form-control form-control-sm" placeholder="Optional bullet points (one per line)">{{ implode("\n", $row['list'] ?? []) }}</textarea></div>
                            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-remove-row>&times;</button></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- ==================== TEMPLATE: REVIEWS ==================== --}}
    @if ($tpl === 'reviews')
        <div class="col-12">
            <div class="alert alert-info small mb-0">
                <i class="fa-solid fa-star me-1"></i>
                The reviews themselves are managed in <a href="{{ route('admin.testimonials.index') }}">Website content → Reviews</a>.
                Reviews sent from this page by travellers wait there for your approval.
            </div>
        </div>
        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">1. Rating Summary &amp; Trust Points</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-add-row="rev-trust">+ Add point</button>
                </div>
                <div class="card-body row g-3">
                    <div class="col-md-4"><label class="form-label">Kicker</label><input type="text" name="sec[summary_kicker]" class="form-control" value="{{ $sec['summary_kicker'] ?? '' }}"></div>
                    <div class="col-md-8"><label class="form-label">Heading</label><input type="text" name="sec[summary_heading]" class="form-control" value="{{ $sec['summary_heading'] ?? '' }}"></div>
                    <div class="col-12"><label class="form-label">Intro text</label><textarea name="sec[summary_text]" rows="2" class="form-control">{{ $sec['summary_text'] ?? '' }}</textarea></div>
                    <div class="col-12" id="rev-trust">
                        @foreach (($sec['trust_points'] ?? [['icon' => 'fa-user-check', 'title' => '', 'text' => '']]) as $i => $row)
                            <div class="row g-2 align-items-start border rounded p-2 mb-2 bg-white" data-row>
                                <div class="col-md-3"><input type="text" name="sec[trust_points][{{ $i }}][icon]" class="form-control form-control-sm" value="{{ $row['icon'] ?? '' }}" placeholder="fa-user-check"></div>
                                <div class="col-md-4"><input type="text" name="sec[trust_points][{{ $i }}][title]" class="form-control form-control-sm" value="{{ $row['title'] ?? '' }}" placeholder="Title"></div>
                                <div class="col-md-4"><input type="text" name="sec[trust_points][{{ $i }}][text]" class="form-control form-control-sm" value="{{ $row['text'] ?? '' }}" placeholder="Short note"></div>
                                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-remove-row>&times;</button></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light fw-semibold">2. Review List &amp; “Write a Review” Form</div>
                <div class="card-body row g-3">
                    <div class="col-md-4"><label class="form-label">Review list heading</label><input type="text" name="sec[list_heading]" class="form-control" value="{{ $sec['list_heading'] ?? '' }}"></div>
                    <div class="col-md-3"><label class="form-label">Form kicker</label><input type="text" name="sec[form_kicker]" class="form-control" value="{{ $sec['form_kicker'] ?? '' }}"></div>
                    <div class="col-md-5"><label class="form-label">Form heading</label><input type="text" name="sec[form_heading]" class="form-control" value="{{ $sec['form_heading'] ?? '' }}"></div>
                    <div class="col-12"><label class="form-label">Form intro text</label><textarea name="sec[form_text]" rows="2" class="form-control">{{ $sec['form_text'] ?? '' }}</textarea></div>
                    <div class="col-md-4"><label class="form-label">Thank-you heading</label><input type="text" name="sec[thanks_heading]" class="form-control" value="{{ $sec['thanks_heading'] ?? '' }}"></div>
                    <div class="col-md-8"><label class="form-label">Thank-you message</label><input type="text" name="sec[thanks_text]" class="form-control" value="{{ $sec['thanks_text'] ?? '' }}"></div>
                </div>
            </div>
        </div>
    @endif

    {{-- Bottom CTA band (shared by 6 templates, excluding payment-procedure & standard) --}}
    @if (in_array($tpl, ['our-vision', 'legal-documents', 'why-jaunt-nepal', 'responsible-travel', 'terms-and-conditions', 'privacy-policy', 'reviews'], true))
        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light fw-semibold">Bottom Callout Banner</div>
                <div class="card-body row g-3">
                    <div class="col-md-4"><label class="form-label">Kicker</label><input type="text" name="sec[cta_kicker]" class="form-control" value="{{ $sec['cta_kicker'] ?? '' }}"></div>
                    <div class="col-md-8"><label class="form-label">Heading</label><input type="text" name="sec[cta_heading]" class="form-control" value="{{ $sec['cta_heading'] ?? '' }}"></div>
                    <div class="col-12"><label class="form-label">Banner text</label><textarea name="sec[cta_text]" rows="2" class="form-control">{{ $sec['cta_text'] ?? '' }}</textarea></div>
                </div>
            </div>
        </div>
    @endif

    {{-- Rich text editor for standard/custom pages --}}
    @if ($tpl === 'standard')
        <x-admin.field
            name="content"
            label="Page content"
            type="textarea"
            rows="18"
            :value="$page->content"
            data-rich-editor
            col="col-12"
            help="Full rich-text content for custom standalone pages."
        />
    @endif

    <x-admin.seo-fields :model="$page" />
</x-admin.form-page>
@endsection

@push('scripts')
<script>
document.addEventListener('click', function (e) {
    const removeBtn = e.target.closest('[data-remove-row]');
    if (removeBtn) {
        const row = removeBtn.closest('[data-row]');
        const container = row?.parentElement;
        if (container && container.querySelectorAll('[data-row]').length > 1) {
            row.remove();
        } else if (row) {
            row.querySelectorAll('input:not([type=hidden]), textarea').forEach(el => { el.value = ''; });
        }
        return;
    }

    const addBtn = e.target.closest('[data-add-row]');
    if (addBtn) {
        const container = document.getElementById(addBtn.dataset.addRow);
        if (!container) return;
        const rows = container.querySelectorAll('[data-row]');
        const template = rows[rows.length - 1];
        if (!template) return;
        const clone = template.cloneNode(true);
        const nextIndex = rows.length + Math.floor(Math.random() * 1000);
        clone.querySelectorAll('input, textarea, select').forEach(el => {
            if (el.name) {
                el.name = el.name.replace(/\[\d+\]/, '[' + nextIndex + ']');
            }
            if (el.type === 'checkbox' || el.type === 'radio') {
                el.checked = false;
            } else if (el.type !== 'file') {
                el.value = '';
            }
        });
        clone.querySelectorAll('a, .small.mt-1').forEach(el => el.remove());
        container.appendChild(clone);
    }
});
</script>
@endpush
