@extends('admin.layout')
@section('title', 'Navigation menu')

@php
    $menuIcons = [
        'trekking' => 'fa-mountain-sun',
        'destinations' => 'fa-location-dot',
        'tours' => 'fa-map',
        'activities' => 'fa-person-hiking',
        'about' => 'fa-circle-info',
        'guides' => 'fa-user-group',
        'blog' => 'fa-newspaper',
        'contact' => 'fa-envelope',
    ];
@endphp

@push('head')
<style>
    .menu-hero { position: relative; overflow: hidden; padding: 26px 28px; border-radius: 18px; color: #fff; background: radial-gradient(circle at 85% 15%, rgb(91 170 255 / 27%), transparent 32%), linear-gradient(120deg, #082f61, #0b579d); box-shadow: 0 16px 34px rgb(8 47 97 / 18%); }
    .menu-hero p { color: #d7e5f6; }
    .menu-hero-icon { display: grid; width: 52px; height: 52px; place-items: center; border: 1px solid rgb(255 255 255 / 28%); border-radius: 15px; color: #fff; background: rgb(255 255 255 / 12%); font-size: 1.25rem; }
    .menu-hero .btn-light { color: var(--brand); }
    .menu-layout { align-items: flex-start; }
    .menu-addbar { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; padding: 16px 18px; border: 1px solid var(--line); border-radius: 14px; background: #fff; box-shadow: 0 5px 16px rgb(15 23 42 / 4%); }
    .menu-addbar-copy { flex: 1 1 220px; }
    .menu-addbar-copy strong { display: block; color: var(--ink); }
    .menu-addbar-copy span { color: var(--muted); font-size: .82rem; }
    .menu-addbar .form-select { width: auto; min-width: 175px; }
    .menu-list { display: grid; gap: 14px; margin-top: 14px; }
    .menu-card { overflow: hidden; border: 1px solid var(--line); border-radius: 15px; background: #fff; box-shadow: 0 5px 16px rgb(15 23 42 / 4%); transition: border-color .15s ease, box-shadow .15s ease, transform .15s ease; }
    .menu-card:hover { border-color: #bed1e8; box-shadow: 0 10px 24px rgb(15 23 42 / 8%); transform: translateY(-1px); }
    .menu-card-head { display: flex; align-items: center; gap: 12px; padding: 15px 18px; border-bottom: 1px solid #edf1f6; background: #fbfcfe; }
    .menu-order { display: grid; width: 34px; height: 34px; flex: 0 0 34px; place-items: center; border-radius: 11px; color: var(--brand); background: #eaf1fa; font-size: .78rem; font-weight: 800; }
    .menu-kind-icon { display: grid; width: 38px; height: 38px; flex: 0 0 38px; place-items: center; border-radius: 12px; color: #fff; background: linear-gradient(145deg, #0b579d, #082f61); }
    .menu-card-title { min-width: 0; flex: 1; }
    .menu-card-title strong { display: block; overflow: hidden; color: var(--ink); font-size: .95rem; text-overflow: ellipsis; white-space: nowrap; }
    .menu-card-title span { color: var(--muted); font-size: .75rem; }
    .menu-actions { display: flex; gap: 4px; }
    .menu-actions .btn { width: 34px; height: 34px; padding: 0; border-color: #e8edf4; color: #52657a; background: #fff; }
    .menu-actions .btn:disabled { opacity: .35; }
    .menu-actions .btn-danger-soft { color: #a63c46; }
    .menu-card-body { padding: 18px; }
    .menu-field-label { display: flex; align-items: center; gap: 7px; margin-bottom: 6px; color: #52657a; font-size: .76rem; font-weight: 700; }
    .menu-field-label i { color: #8ba0b7; }
    .menu-card .form-control { min-height: 43px; border-color: #dfe6ef; border-radius: 9px; }
    .menu-card .form-control:focus { border-color: #77a6d9; box-shadow: 0 0 0 .2rem rgb(11 63 128 / 10%); }
    .menu-subbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 16px; padding-top: 14px; border-top: 1px solid #edf1f6; }
    .menu-subbar-label { display: flex; align-items: center; gap: 9px; color: #52657a; font-size: .82rem; font-weight: 700; }
    .menu-subbar-label i { color: var(--brand); }
    .menu-count { min-width: 25px; padding: 2px 7px; border-radius: 99px; color: var(--brand); background: #eaf1fa; font-size: .7rem; text-align: center; }
    .menu-details { margin-top: 12px; padding: 12px; border-radius: 11px; background: #f7f9fc; }
    .menu-details summary { color: var(--brand); font-size: .82rem; font-weight: 700; cursor: pointer; }
    .menu-children { display: grid; gap: 9px; margin-top: 12px; }
    .menu-child-row { padding: 10px; border: 1px solid #e6ebf2; border-radius: 10px; background: #fff; }
    .menu-trekking-regions { margin-top: 14px; padding: 14px; border: 1px solid #e1eaf4; border-radius: 12px; background: linear-gradient(135deg, #f8fbff, #f0f6fc); }
    .menu-trekking-regions[hidden] { display: none; }
    .menu-trekking-regions-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 10px; }
    .menu-trekking-regions-head strong, .menu-trekking-regions-head span { display: block; }
    .menu-trekking-regions-head strong { color: var(--ink); font-size: .84rem; }
    .menu-trekking-regions-head span { margin-top: 3px; color: var(--muted); font-size: .72rem; }
    .menu-region-list { display: flex; flex-wrap: wrap; gap: 7px; }
    .menu-region-chip { display: inline-flex; align-items: center; gap: 7px; padding: 5px 9px; border: 1px solid #dfe8f2; border-radius: 999px; color: var(--brand); background: #fff; font-size: .75rem; font-weight: 700; text-decoration: none; }
    .menu-region-chip:hover { border-color: #9eb8d4; color: var(--brand); background: #f9fcff; }
    .menu-region-chip span { color: var(--muted); font-size: .68rem; }
    .menu-region-help { margin: 10px 0 0; color: var(--muted); font-size: .75rem; }
    .menu-preview { position: sticky; top: 90px; overflow: hidden; border: 1px solid var(--line); border-radius: 16px; background: #fff; box-shadow: 0 10px 28px rgb(15 23 42 / 7%); }
    .menu-preview-head { padding: 15px 18px; border-bottom: 1px solid var(--line); }
    .menu-preview-head strong { display: block; color: var(--ink); }
    .menu-preview-head span { color: var(--muted); font-size: .78rem; }
    .menu-preview-window { padding: 14px; background: #f5f8fc; }
    .menu-preview-browser { overflow: hidden; border: 1px solid #e5eaf2; border-radius: 11px; background: #fff; box-shadow: 0 6px 16px rgb(15 23 42 / 5%); }
    .preview-browser-bar { display: flex; gap: 5px; padding: 9px 11px; border-bottom: 1px solid #edf1f6; background: #fbfcfe; }
    .preview-browser-bar i { width: 7px; height: 7px; border-radius: 50%; background: #d4dce6; }
    .preview-brand { display: flex; align-items: center; gap: 8px; padding: 12px 13px 8px; }
    .preview-brand img { width: 28px; height: 28px; object-fit: contain; }
    .preview-brand strong { overflow: hidden; color: var(--ink); font-size: .75rem; text-overflow: ellipsis; white-space: nowrap; }
    .preview-links { display: flex; flex-wrap: wrap; gap: 5px 10px; padding: 8px 13px 14px; }
    .preview-link { display: inline-flex; align-items: center; gap: 4px; color: #52657a; font-size: .65rem; font-weight: 700; }
    .preview-link i { color: #9babbd; font-size: .55rem; }
    .preview-empty { padding: 8px 13px 14px; color: var(--muted); font-size: .7rem; }
    .menu-preview-note { display: flex; gap: 9px; padding: 13px 16px; color: var(--muted); font-size: .78rem; line-height: 1.5; }
    .menu-preview-note i { margin-top: 3px; color: #d4931c; }
    .menu-save-footer { display: flex; justify-content: flex-end; padding: 16px 18px; border-top: 1px solid var(--line); background: #fff; }
    @media (max-width: 991.98px) { .menu-preview { position: static; } }
    @media (max-width: 575.98px) { .menu-hero { padding: 20px; } .menu-card-head { padding: 12px; gap: 8px; } .menu-card-body { padding: 14px; } .menu-actions { gap: 2px; } .menu-actions .btn { width: 30px; height: 30px; } }
</style>
@endpush

@section('content')
<form method="POST" action="{{ route('admin.menus.update') }}" id="menu-form">
    @csrf
    @method('PUT')

    <div class="menu-hero d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <span class="menu-hero-icon"><i class="fa-solid fa-bars-staggered"></i></span>
            <div>
                <div class="small text-uppercase fw-semibold opacity-75 mb-1">Website controls</div>
                <h2 class="h4 mb-1">Navigation menu</h2>
                <p class="mb-0">Arrange your links, update labels, and build dropdowns.</p>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-light" href="{{ route('admin.settings.edit') }}"><i class="fa-solid fa-sliders me-2"></i>Site settings</a>
            <button class="btn btn-light fw-semibold" type="submit"><i class="fa-solid fa-floppy-disk me-2"></i>Save menu</button>
        </div>
    </div>

    <div class="row g-4 menu-layout">
        <div class="col-lg-8">
            <div class="menu-addbar">
                <span class="menu-hero-icon text-primary bg-light border-0"><i class="fa-solid fa-plus"></i></span>
                <div class="menu-addbar-copy"><strong>Add a navigation item</strong><span>Choose a standard page or create a custom link.</span></div>
                <select class="form-select" id="new-menu-type" aria-label="Select menu item type">
                    @foreach ($standardKeys as $key)
                        @unless (collect($menuItems)->contains('key', $key))
                            <option value="{{ $key }}">{{ ucfirst($key) }}</option>
                        @endunless
                    @endforeach
                    <option value="custom">Custom link</option>
                </select>
                <button class="btn btn-brand" type="button" id="add-menu-item">Add item</button>
            </div>

            <div class="menu-list" id="menu-items">
                @foreach ($menuItems as $index => $item)
                    @php
                        $itemKey = $item['key'] ?? 'custom-'.$index;
                        $itemIsStandard = in_array($itemKey, $standardKeys, true);
                        $childCount = count($item['children'] ?? []);
                    @endphp
                    <article class="menu-card" data-menu-row data-index="{{ $index }}" data-key="{{ $itemKey }}">
                        <input type="hidden" name="menu_items[{{ $index }}][key]" value="{{ $itemKey }}">
                        <header class="menu-card-head">
                            <span class="menu-order" data-order-number>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="menu-kind-icon"><i class="fa-solid {{ $menuIcons[$itemKey] ?? 'fa-arrow-up-right-from-square' }}"></i></span>
                            <div class="menu-card-title">
                                <strong data-card-title>{{ $item['label'] ?? 'Untitled link' }}</strong>
                                <span>{{ $itemKey === 'trekking' ? 'Mega menu' : ($itemIsStandard ? ucfirst($itemKey).' page' : 'Custom link') }}</span>
                            </div>
                            <div class="menu-actions">
                                <button class="btn" type="button" data-menu-up aria-label="Move {{ $item['label'] ?? 'menu item' }} up" title="Move up"><i class="fa-solid fa-arrow-up"></i></button>
                                <button class="btn" type="button" data-menu-down aria-label="Move {{ $item['label'] ?? 'menu item' }} down" title="Move down"><i class="fa-solid fa-arrow-down"></i></button>
                                <button class="btn btn-danger-soft" type="button" data-remove-menu aria-label="Remove {{ $item['label'] ?? 'menu item' }}" title="Remove item"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </header>
                        <div class="menu-card-body">
                            <div class="row g-3">
                                <div class="col-md-5">
                                    <label class="menu-field-label"><i class="fa-solid fa-font"></i>Menu label</label>
                                    <input class="form-control" name="menu_items[{{ $index }}][label]" value="{{ $item['label'] ?? '' }}" placeholder="e.g. Trekking" data-menu-label required>
                                </div>
                                <div class="col-md-7">
                                    <label class="menu-field-label"><i class="fa-solid fa-link"></i>Page address</label>
                                    <input class="form-control" name="menu_items[{{ $index }}][url]" value="{{ $item['url'] ?? '' }}" placeholder="/trekking or https://example.com" data-menu-url required>
                                </div>
                            </div>
                            @if ($itemKey === 'trekking')
                                <section class="menu-trekking-regions">
                                    <div class="menu-trekking-regions-head">
                                        <div><strong><i class="fa-solid fa-mountain-sun me-1"></i>Region submenus</strong><span>Shown as region tabs in the frontend mega menu</span></div>
                                        <div class="d-flex gap-2">
                                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.regions.index') }}">Manage regions</a>
                                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.regions.create') }}"><i class="fa-solid fa-plus me-1"></i>Add region</a>
                                        </div>
                                    </div>
                                    @if ($trekRegions->isNotEmpty())
                                        <div class="menu-region-list">
                                            @foreach ($trekRegions as $region)
                                                <a class="menu-region-chip" href="{{ route('admin.regions.edit', $region) }}">
                                                    {{ $region->name }} <span>{{ $region->treks_count }} {{ \Illuminate\Support\Str::plural('trek', $region->treks_count) }}</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="menu-region-help">No active Nepal trek regions are linked yet. Add a region and select it in a Nepal trek to show its submenu.</p>
                                    @endif
                                </section>
                            @endif
                            <div class="menu-subbar">
                                <div class="menu-subbar-label"><i class="fa-solid fa-list"></i><span data-child-heading>{{ $itemKey === 'trekking' ? 'More trekking links' : 'Dropdown links' }}</span> <span class="menu-count" data-child-count>{{ $childCount }}</span></div>
                                <button class="btn btn-sm btn-outline-secondary" type="button" data-add-child data-next-child="{{ $childCount }}"><i class="fa-solid fa-plus me-1"></i><span data-child-add-label>{{ $itemKey === 'trekking' ? 'Add trekking link' : 'Add dropdown link' }}</span></button>
                            </div>
                            <details class="menu-details">
                                <summary data-child-summary>{{ $itemKey === 'trekking' ? 'Edit more trekking links' : 'Edit dropdown links' }}</summary>
                                <div class="menu-children">
                                    @foreach (($item['children'] ?? []) as $childIndex => $child)
                                        <div class="menu-child-row row g-2 align-items-end">
                                            <div class="col-md-5"><label class="menu-field-label">Link label</label><input class="form-control" name="menu_items[{{ $index }}][children][{{ $childIndex }}][label]" value="{{ $child['label'] ?? '' }}" placeholder="Nepal"></div>
                                            <div class="col-md-6"><label class="menu-field-label">Page address</label><input class="form-control" name="menu_items[{{ $index }}][children][{{ $childIndex }}][url]" value="{{ $child['url'] ?? '' }}" placeholder="/destinations"></div>
                                            <div class="col-md-1"><button class="btn btn-light text-danger w-100" type="button" data-remove-child aria-label="Remove dropdown link"><i class="fa-solid fa-xmark"></i></button></div>
                                        </div>
                                    @endforeach
                                </div>
                            </details>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="menu-save-footer panel mt-3">
                <span class="me-auto small text-secondary align-self-center">Changes appear on the website after saving.</span>
                <button class="btn btn-brand px-4" type="submit"><i class="fa-solid fa-floppy-disk me-1"></i>Save menu</button>
            </div>
        </div>

        <aside class="col-lg-4">
            <div class="menu-preview">
                <div class="menu-preview-head"><strong>Live menu preview</strong><span>Updates as you edit</span></div>
                <div class="menu-preview-window">
                    <div class="menu-preview-browser">
                        <div class="preview-browser-bar"><i></i><i></i><i></div>
                        <div class="preview-brand">
                            <img src="{{ $siteSettings['logo'] }}" alt="">
                            <strong>{{ $siteSettings['site_name'] }}</strong>
                        </div>
                        <div class="preview-links" id="preview-links">
                            @forelse ($menuItems as $item)
                                <span class="preview-link">{{ $item['label'] ?? 'Untitled link' }}@if (!empty($item['children']) || ($item['key'] ?? '') === 'trekking') <i class="fa-solid fa-chevron-down"></i>@endif</span>
                            @empty
                                <span class="preview-empty">Add a link to preview your menu.</span>
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="menu-preview-note"><i class="fa-solid fa-lightbulb"></i><span>Trekking region tabs come from Regions assigned to active Nepal treks. Manage the extra links below each menu item.</span></div>
            </div>
        </aside>
    </div>
</form>

<template id="menu-item-template">
    <article class="menu-card" data-menu-row data-index="__INDEX__" data-key="__KEY__">
        <input type="hidden" name="menu_items[__INDEX__][key]" value="__KEY__">
        <header class="menu-card-head">
            <span class="menu-order" data-order-number>__ORDER__</span>
            <span class="menu-kind-icon"><i class="fa-solid __ICON__"></i></span>
            <div class="menu-card-title"><strong data-card-title>__LABEL__</strong><span>__TYPE__</span></div>
            <div class="menu-actions">
                <button class="btn" type="button" data-menu-up aria-label="Move menu item up" title="Move up"><i class="fa-solid fa-arrow-up"></i></button>
                <button class="btn" type="button" data-menu-down aria-label="Move menu item down" title="Move down"><i class="fa-solid fa-arrow-down"></i></button>
                <button class="btn btn-danger-soft" type="button" data-remove-menu aria-label="Remove menu item" title="Remove item"><i class="fa-solid fa-trash"></i></button>
            </div>
        </header>
        <div class="menu-card-body">
            <div class="row g-3">
                <div class="col-md-5"><label class="menu-field-label"><i class="fa-solid fa-font"></i>Menu label</label><input class="form-control" name="menu_items[__INDEX__][label]" value="__LABEL__" data-menu-label required></div>
                <div class="col-md-7"><label class="menu-field-label"><i class="fa-solid fa-link"></i>Page address</label><input class="form-control" name="menu_items[__INDEX__][url]" value="__URL__" data-menu-url required></div>
            </div>
            <section class="menu-trekking-regions" data-region-submenus hidden>
                <div class="menu-trekking-regions-head">
                    <div><strong><i class="fa-solid fa-mountain-sun me-1"></i>Region submenus</strong><span>Shown as region tabs in the frontend mega menu</span></div>
                    <div class="d-flex gap-2">
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.regions.index') }}">Manage regions</a>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.regions.create') }}"><i class="fa-solid fa-plus me-1"></i>Add region</a>
                    </div>
                </div>
                @if ($trekRegions->isNotEmpty())
                    <div class="menu-region-list">
                        @foreach ($trekRegions as $region)
                            <a class="menu-region-chip" href="{{ route('admin.regions.edit', $region) }}">
                                {{ $region->name }} <span>{{ $region->treks_count }} {{ \Illuminate\Support\Str::plural('trek', $region->treks_count) }}</span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="menu-region-help">No active Nepal trek regions are linked yet. Add a region and select it in a Nepal trek to show its submenu.</p>
                @endif
            </section>
            <div class="menu-subbar">
                <div class="menu-subbar-label"><i class="fa-solid fa-list"></i><span data-child-heading>Dropdown links</span> <span class="menu-count" data-child-count>0</span></div>
                <button class="btn btn-sm btn-outline-secondary" type="button" data-add-child data-next-child="0"><i class="fa-solid fa-plus me-1"></i><span data-child-add-label>Add dropdown link</span></button>
            </div>
            <details class="menu-details"><summary data-child-summary>Edit dropdown links</summary><div class="menu-children"></div></details>
        </div>
    </article>
</template>
<template id="menu-child-template">
    <div class="menu-child-row row g-2 align-items-end">
        <div class="col-md-5"><label class="menu-field-label">Link label</label><input class="form-control" name="menu_items[__INDEX__][children][__CHILD__][label]" placeholder="Page name"></div>
        <div class="col-md-6"><label class="menu-field-label">Page address</label><input class="form-control" name="menu_items[__INDEX__][children][__CHILD__][url]" placeholder="/page"></div>
        <div class="col-md-1"><button class="btn btn-light text-danger w-100" type="button" data-remove-child aria-label="Remove dropdown link"><i class="fa-solid fa-xmark"></i></button></div>
    </div>
</template>
@endsection

@push('scripts')
<script>
    (() => {
        const standardUrls = {
            trekking: '/trekking', destinations: '/destinations', tours: '/tours',
            activities: '/activities', about: '/about', guides: '/guides',
            blog: '/blog', contact: '/contact',
        };
        const menuIcons = {
            trekking: 'fa-mountain-sun', destinations: 'fa-location-dot', tours: 'fa-map',
            activities: 'fa-person-hiking', about: 'fa-circle-info', guides: 'fa-user-group',
            blog: 'fa-newspaper', contact: 'fa-envelope',
        };
        const container = document.getElementById('menu-items');
        const typeSelect = document.getElementById('new-menu-type');
        const preview = document.getElementById('preview-links');
        const existingIndexes = [...container.querySelectorAll('[data-menu-row]')].map((row) => Number(row.dataset.index));
        let nextIndex = existingIndexes.length ? Math.max(...existingIndexes) + 1 : 0;

        const updateOrder = () => {
            const rows = [...container.querySelectorAll('[data-menu-row]')];
            rows.forEach((row, index) => {
                row.querySelector('[data-order-number]').textContent = String(index + 1).padStart(2, '0');
                row.querySelector('[data-menu-up]').disabled = index === 0;
                row.querySelector('[data-menu-down]').disabled = index === rows.length - 1;
            });
        };

        const updateChildCount = (row) => {
            const count = row.querySelectorAll('.menu-child-row').length;
            row.querySelector('[data-child-count]').textContent = count;
        };

        const syncMenuType = (row) => {
            const isTrekking = row.dataset.key === 'trekking';
            const heading = row.querySelector('[data-child-heading]');
            const addLabel = row.querySelector('[data-child-add-label]');
            const summary = row.querySelector('[data-child-summary]');
            const regionSubmenus = row.querySelector('[data-region-submenus]');
            const cardType = row.querySelector('.menu-card-title span');
            if (heading) heading.textContent = isTrekking ? 'More trekking links' : 'Dropdown links';
            if (addLabel) addLabel.textContent = isTrekking ? 'Add trekking link' : 'Add dropdown link';
            if (summary) summary.textContent = isTrekking ? 'Edit more trekking links' : 'Edit dropdown links';
            if (regionSubmenus) regionSubmenus.hidden = !isTrekking;
            if (cardType && isTrekking) cardType.textContent = 'Mega menu';
        };

        const updatePreview = () => {
            const rows = [...container.querySelectorAll('[data-menu-row]')];
            preview.replaceChildren();
            if (!rows.length) {
                const empty = document.createElement('span');
                empty.className = 'preview-empty';
                empty.textContent = 'Add a link to preview your menu.';
                preview.append(empty);
                return;
            }
            rows.forEach((row) => {
                const link = document.createElement('span');
                link.className = 'preview-link';
                const label = document.createElement('span');
                label.textContent = row.querySelector('[data-menu-label]').value || 'Untitled link';
                link.append(label);
                if (row.querySelectorAll('.menu-child-row').length || row.dataset.key === 'trekking') {
                    const arrow = document.createElement('i');
                    arrow.className = 'fa-solid fa-chevron-down';
                    link.append(arrow);
                }
                preview.append(link);
            });
        };

        const refresh = () => {
            updateOrder();
            updatePreview();
        };

        container.querySelectorAll('[data-menu-row]').forEach(syncMenuType);

        document.getElementById('add-menu-item').addEventListener('click', () => {
            const type = typeSelect.value;
            if (!type) return;
            const key = type === 'custom' ? `custom-${Date.now()}` : type;
            const label = type === 'custom' ? 'New custom link' : type.charAt(0).toUpperCase() + type.slice(1);
            const template = document.getElementById('menu-item-template');
            const html = template.innerHTML
                .replaceAll('__INDEX__', nextIndex++)
                .replaceAll('__KEY__', key)
                .replaceAll('__ORDER__', String(container.querySelectorAll('[data-menu-row]').length + 1).padStart(2, '0'))
                .replaceAll('__ICON__', menuIcons[type] || 'fa-arrow-up-right-from-square')
                .replaceAll('__TYPE__', type === 'custom' ? 'Custom link' : (type === 'trekking' ? 'Mega menu' : `${label} page`))
                .replaceAll('__LABEL__', label)
                .replaceAll('__URL__', standardUrls[type] || '/');
            container.insertAdjacentHTML('beforeend', html);
            syncMenuType(container.lastElementChild);
            if (type !== 'custom') typeSelect.querySelector(`option[value="${type}"]`)?.remove();
            refresh();
        });

        document.addEventListener('input', (event) => {
            if (event.target.matches('[data-menu-label]')) {
                const row = event.target.closest('[data-menu-row]');
                row.querySelector('[data-card-title]').textContent = event.target.value || 'Untitled link';
                updatePreview();
            }
        });

        document.addEventListener('click', (event) => {
            const addChild = event.target.closest('[data-add-child]');
            if (addChild) {
                const row = addChild.closest('[data-menu-row]');
                const childIndex = Number(addChild.dataset.nextChild || 0);
                const template = document.getElementById('menu-child-template');
                row.querySelector('.menu-children').insertAdjacentHTML(
                    'beforeend',
                    template.innerHTML.replaceAll('__INDEX__', row.dataset.index).replaceAll('__CHILD__', childIndex),
                );
                row.querySelector('.menu-details').open = true;
                addChild.dataset.nextChild = String(childIndex + 1);
                updateChildCount(row);
                updatePreview();
            }

            const removeChild = event.target.closest('[data-remove-child]');
            if (removeChild) {
                const childRow = removeChild.closest('.menu-child-row');
                const menuRow = childRow.closest('[data-menu-row]');
                childRow.remove();
                updateChildCount(menuRow);
                updatePreview();
            }

            const removeMenu = event.target.closest('[data-remove-menu]');
            if (removeMenu) {
                const menuRow = removeMenu.closest('[data-menu-row]');
                const key = menuRow.dataset.key;
                if (standardUrls[key] && !typeSelect.querySelector(`option[value="${key}"]`)) {
                    const option = new Option(key.charAt(0).toUpperCase() + key.slice(1), key);
                    typeSelect.insertBefore(option, typeSelect.querySelector('option[value="custom"]'));
                }
                menuRow.remove();
                refresh();
            }

            const moveUp = event.target.closest('[data-menu-up]');
            if (moveUp) {
                const row = moveUp.closest('[data-menu-row]');
                if (row.previousElementSibling) row.parentElement.insertBefore(row, row.previousElementSibling);
                refresh();
            }

            const moveDown = event.target.closest('[data-menu-down]');
            if (moveDown) {
                const row = moveDown.closest('[data-menu-row]');
                if (row.nextElementSibling) row.parentElement.insertBefore(row.nextElementSibling, row);
                refresh();
            }
        });

        refresh();
    })();
</script>
@endpush
