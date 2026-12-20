@extends('admin.layout')
@section('title', 'Site settings')

@php
    $settings = $siteSettings->publicSettings();
    $socialLinks = old('social_links', $settings['social_links'] ?? []);
    $footerColumns = old('footer_columns', $settings['footer_columns'] ?? []);
    $nextSocialIndex = $socialLinks ? max(array_keys($socialLinks)) + 1 : 0;
    $nextFooterIndex = $footerColumns ? max(array_keys($footerColumns)) + 1 : 0;
    $seoRoutes = old('seo_routes');
    if ($seoRoutes === null) {
        $seoRoutes = [];
        foreach (($settings['seo']['routes'] ?? []) as $path => $routeSeo) {
            $seoRoutes[] = ['path' => $path, 'title' => $routeSeo['title'] ?? '', 'description' => $routeSeo['description'] ?? ''];
        }
    }
    $nextSeoIndex = $seoRoutes ? max(array_keys($seoRoutes)) + 1 : 0;
    $activeSettingsTab = 'brand';
    $errorKeys = collect($errors->keys());
    $themeGroups = \App\Models\SiteSetting::themeFields();
    $themeValues = $settings['theme'] ?? [];
    $homeSections = old('home_sections', $settings['home_sections'] ?? []);
    if ($errorKeys->contains(fn ($key) => str_starts_with($key, 'theme.'))) $activeSettingsTab = 'theme';
    if ($errors->has('social_links') || $errorKeys->contains(fn ($key) => str_starts_with($key, 'social_links.'))) $activeSettingsTab = 'social';
    if ($errors->hasAny(['footer_about', 'footer_copyright', 'footer_columns']) || $errorKeys->contains(fn ($key) => str_starts_with($key, 'footer_columns.'))) $activeSettingsTab = 'footer';
    if ($errors->hasAny(['seo_title', 'seo_description', 'seo_routes']) || $errorKeys->contains(fn ($key) => str_starts_with($key, 'seo_routes.'))) $activeSettingsTab = 'seo';
@endphp

@push('head')
<style>
    .settings-hero { padding: 24px; border-radius: 16px; color: #fff; background: linear-gradient(120deg, var(--brand), var(--brand-dark)); }
    .settings-hero p { color: rgb(255 255 255 / 80%); }
    .theme-group { margin-bottom: 22px; }
    .theme-group h3 { margin: 0 0 12px; padding-bottom: 8px; border-bottom: 1px solid var(--line); font-size: .78rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); }
    .theme-color { display: flex; align-items: center; gap: 8px; padding: 4px 8px 4px 4px; border: 1px solid var(--line); border-radius: 10px; background: #fff; }
    .theme-color input[type=color] { width: 40px; height: 36px; padding: 0; border: 0; border-radius: 8px; background: none; cursor: pointer; }
    .theme-color input[type=text] { width: 100%; min-width: 0; border: 0; outline: 0; font-family: ui-monospace, monospace; font-size: .85rem; text-transform: lowercase; background: transparent; }
    .theme-preview { position: sticky; top: 76px; z-index: 4; overflow: hidden; margin-bottom: 20px; border: 1px solid var(--line); border-radius: 14px; background: var(--p-page_bg, #fff); box-shadow: 0 10px 28px rgb(0 0 0 / 8%); }
    .theme-preview .pv-nav { display: flex; align-items: center; gap: 18px; padding: 10px 16px; font-size: .82rem; font-weight: 600; background: var(--p-nav_bg); color: var(--p-nav_text); }
    .theme-preview .pv-nav b { margin-right: auto; }
    .theme-preview .pv-active { color: var(--p-nav_active); border-bottom: 2px solid var(--p-nav_active); }
    .theme-preview .pv-hover { color: var(--p-nav_hover); }
    .theme-preview .pv-body { padding: 14px 16px; }
    .theme-preview .pv-title { margin: 0 0 4px; color: var(--p-title); font-size: 1.2rem; font-weight: 700; }
    .theme-preview .pv-title span { color: var(--p-title_hover); font-size: .8rem; font-weight: 600; }
    .theme-preview p { margin: 0 0 10px; color: var(--p-text); font-size: .85rem; }
    .theme-preview p small { color: var(--p-muted); }
    .theme-preview .pv-btn { display: inline-block; margin-right: 6px; padding: 7px 16px; border-radius: 999px; font-size: .8rem; font-weight: 600; color: var(--p-button_text); background: var(--p-button_bg); }
    .theme-preview .pv-btn.alt { color: var(--p-button_alt_text); background: var(--p-button_alt_bg); }
    .theme-preview .pv-btn.hov { color: var(--p-button_hover_text); background: var(--p-button_hover_bg); }
    .theme-preview .pv-arrow { display: inline-grid; width: 30px; height: 30px; place-items: center; border-radius: 50%; color: var(--p-arrow); background: var(--p-arrow_bg); vertical-align: middle; }
    .theme-preview .pv-arrow.hov { color: var(--p-arrow_hover); background: var(--p-arrow_hover_bg); }
    .theme-preview .pv-foot { display: flex; gap: 22px; padding: 10px 16px; font-size: .78rem; color: var(--p-footer_text); background: var(--p-footer_bg); }
    .theme-preview .pv-foot b { color: var(--p-footer_heading); }
    .theme-preview .pv-foot .hv { color: var(--p-footer_hover); }
    .section-order-row { display: flex; align-items: center; gap: 12px; padding: 10px 14px; border: 1px solid var(--line); border-radius: 12px; background: #fff; }
    .section-order-row + .section-order-row { margin-top: 8px; }
    .section-order-row .num { display: grid; width: 28px; height: 28px; place-items: center; border-radius: 50%; color: var(--brand); background: var(--brand-soft, #eef2df); font-size: .78rem; font-weight: 700; }
    .settings-section { scroll-margin-top: 90px; }
    .settings-section .panel-head { background: #fbfcfe; }
    .settings-section .section-icon { display: grid; width: 36px; height: 36px; place-items: center; border-radius: 10px; color: var(--brand); background: #eaf1fa; }
    .settings-tabs { flex-wrap: nowrap; gap: 6px; padding: 6px; overflow-x: auto; border: 1px solid var(--line); border-radius: 12px; background: #fff; }
    .settings-tabs .nav-link { white-space: nowrap; color: var(--muted); font-weight: 600; }
    .settings-tabs .nav-link.active { color: #fff; background: var(--brand); }
    .settings-row { padding: 14px; border: 1px solid var(--line); border-radius: 12px; background: #fff; }
    .settings-row + .settings-row { margin-top: 12px; }
    .settings-help { color: var(--muted); font-size: .82rem; }
</style>
@endpush

@section('content')
<div class="settings-hero d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="small text-uppercase fw-semibold opacity-75 mb-1">Website controls</div>
        <h2 class="h4 mb-1">Make the website yours</h2>
        <p class="mb-0">Manage branding, contacts, social profiles, footer and search appearance in one place.</p>
    </div>
    <a class="btn btn-light fw-semibold" href="{{ route('admin.menus.edit') }}"><i class="fa-solid fa-bars-staggered me-2"></i>Manage navigation</a>
</div>

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <ul class="nav nav-pills settings-tabs mb-3" role="tablist">
        <li class="nav-item"><button class="nav-link {{ $activeSettingsTab === 'brand' ? 'active' : '' }}" id="brand-tab" data-bs-toggle="pill" data-bs-target="#brand-pane" type="button" role="tab"><i class="fa-solid fa-id-card me-2"></i>Brand</button></li>
        <li class="nav-item"><button class="nav-link {{ $activeSettingsTab === 'theme' ? 'active' : '' }}" id="theme-tab" data-bs-toggle="pill" data-bs-target="#theme-pane" type="button" role="tab"><i class="fa-solid fa-palette me-2"></i>Theme</button></li>
        <li class="nav-item"><button class="nav-link {{ $activeSettingsTab === 'layout' ? 'active' : '' }}" id="layout-tab" data-bs-toggle="pill" data-bs-target="#layout-pane" type="button" role="tab"><i class="fa-solid fa-table-columns me-2"></i>Home layout</button></li>
        <li class="nav-item"><button class="nav-link {{ $activeSettingsTab === 'social' ? 'active' : '' }}" id="social-tab" data-bs-toggle="pill" data-bs-target="#social-pane" type="button" role="tab"><i class="fa-solid fa-share-nodes me-2"></i>Social</button></li>
        <li class="nav-item"><button class="nav-link {{ $activeSettingsTab === 'footer' ? 'active' : '' }}" id="footer-tab" data-bs-toggle="pill" data-bs-target="#footer-pane" type="button" role="tab"><i class="fa-solid fa-shoe-prints me-2"></i>Footer</button></li>
        <li class="nav-item"><button class="nav-link {{ $activeSettingsTab === 'seo' ? 'active' : '' }}" id="seo-tab" data-bs-toggle="pill" data-bs-target="#seo-pane" type="button" role="tab"><i class="fa-solid fa-magnifying-glass me-2"></i>SEO</button></li>
    </ul>

    <div class="tab-content">
    <div class="tab-pane fade {{ $activeSettingsTab === 'brand' ? 'show active' : '' }}" id="brand-pane" role="tabpanel" aria-labelledby="brand-tab">
    <section class="panel settings-section mb-3" id="brand">
        <div class="panel-head"><span class="section-icon"><i class="fa-solid fa-id-card"></i></span><h2 class="me-auto mb-0">Brand and contact</h2><span class="settings-help">Shown across the public website</span></div>
        <div class="panel-body"><div class="row g-3">
            <x-admin.field name="site_name" label="Website name" :value="$settings['site_name']" required col="col-md-6" />
            <x-admin.field name="tagline" label="Tagline" :value="$settings['tagline']" col="col-md-6" />
            <x-admin.field name="email" label="Contact email" type="email" :value="$settings['email']" col="col-md-4" />
            <x-admin.field name="phone" label="Phone number" :value="$settings['phone']" col="col-md-4" />
            <x-admin.field name="whatsapp" label="WhatsApp number (country code and digits)" :value="$settings['whatsapp']" col="col-md-4" />
            <x-admin.field name="address" label="Address" :value="$settings['address']" col="col-md-6" />
            <x-admin.field name="header_notice" label="Header announcement" :value="$settings['header_notice']" col="col-md-6" help="Leave blank to hide the announcement." />
            <x-admin.image name="logo" label="Website logo" :url="$settings['logo']" col="col-md-6" />
            <x-admin.image name="favicon" label="Browser icon" :url="$settings['favicon'] ?: null" col="col-md-6" />
        </div></div>
    </section>

    </div>

    <div class="tab-pane fade {{ $activeSettingsTab === 'theme' ? 'show active' : '' }}" id="theme-pane" role="tabpanel" aria-labelledby="theme-tab">
    <section class="panel settings-section mb-3" id="theme">
        <div class="panel-head"><span class="section-icon"><i class="fa-solid fa-palette"></i></span><h2 class="me-auto mb-0">Website theme</h2>
            <label class="form-check form-switch mb-0 small text-danger"><input class="form-check-input" type="checkbox" name="reset_theme" value="1"> Reset everything to the default theme on save</label></div>
        <div class="panel-body">
            <div class="theme-preview" id="theme-preview" aria-label="Live preview">
                <div class="pv-nav"><b>{{ $settings['site_name'] }}</b><span class="pv-active">Active</span><span>Menu link</span><span class="pv-hover">Hovered</span></div>
                <div class="pv-body">
                    <h4 class="pv-title">Section title <span>· title on hover</span></h4>
                    <p>Body text looks like this. <small>Muted caption text.</small></p>
                    <span class="pv-btn">Primary</span><span class="pv-btn hov">Hover</span><span class="pv-btn alt">Gold</span>
                    <span class="pv-arrow ms-2"><i class="fa-solid fa-arrow-right"></i></span><span class="pv-arrow hov"><i class="fa-solid fa-arrow-right"></i></span>
                </div>
                <div class="pv-foot"><b>Footer</b><span>Footer text</span><span class="hv">Link hover</span></div>
            </div>

            @foreach ($themeGroups as $groupName => $fields)
                <div class="theme-group">
                    <h3>{{ $groupName }}</h3>
                    <div class="row g-3">
                        @foreach ($fields as $key => $field)
                            @php $current = old("theme.{$key}", $themeValues[$key] ?? $field[2]); @endphp
                            <div class="col-sm-6 col-lg-3">
                                <label class="form-label" for="theme-{{ $key }}">{{ $field[0] }}</label>
                                @if ($field[1] === 'color')
                                    <div class="theme-color">
                                        <input type="color" id="theme-{{ $key }}" name="theme[{{ $key }}]" value="{{ $current }}" data-theme-key="{{ $key }}">
                                        <input type="text" value="{{ $current }}" maxlength="7" aria-label="{{ $field[0] }} hex code" data-theme-hex="{{ $key }}">
                                    </div>
                                @else
                                    <select class="form-select" id="theme-{{ $key }}" name="theme[{{ $key }}]">
                                        @foreach ($field[4] as $optValue => $optLabel)
                                            <option value="{{ $optValue }}" @selected((string) $current === (string) $optValue)>{{ $optLabel }}</option>
                                        @endforeach
                                    </select>
                                @endif
                                @error("theme.{$key}")<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                <div class="settings-help mt-1">{{ $field[3] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    </div>

    <div class="tab-pane fade {{ $activeSettingsTab === 'layout' ? 'show active' : '' }}" id="layout-pane" role="tabpanel" aria-labelledby="layout-tab">
    <section class="panel settings-section mb-3" id="layout">
        <div class="panel-head"><span class="section-icon"><i class="fa-solid fa-table-columns"></i></span><h2 class="me-auto mb-0">Home page layout</h2><span class="settings-help">Turn sections on or off and change their order</span></div>
        <div class="panel-body">
            <div id="home-sections">
                @foreach ($homeSections as $index => $section)
                    @php $enabled = (bool) ($section['enabled'] ?? true); @endphp
                    <div class="section-order-row">
                        <span class="num">{{ $loop->iteration }}</span>
                        <input type="hidden" name="home_sections[{{ $index }}][key]" value="{{ $section['key'] }}">
                        <input type="hidden" name="home_sections[{{ $index }}][enabled]" value="0">
                        <div class="form-check form-switch mb-0 me-auto">
                            <input class="form-check-input" type="checkbox" role="switch" id="sec-{{ $section['key'] }}" name="home_sections[{{ $index }}][enabled]" value="1" @checked($enabled)>
                            <label class="form-check-label fw-semibold" for="sec-{{ $section['key'] }}">{{ \App\Models\SiteSetting::homeSectionCatalog()[$section['key']] ?? $section['key'] }}</label>
                        </div>
                        <button class="btn btn-sm btn-light" type="button" data-move="-1" title="Move up"><i class="fa-solid fa-arrow-up"></i></button>
                        <button class="btn btn-sm btn-light" type="button" data-move="1" title="Move down"><i class="fa-solid fa-arrow-down"></i></button>
                    </div>
                @endforeach
            </div>
            <p class="settings-help mt-3 mb-0">Sections that have no content yet (for example no testimonials) stay hidden automatically. Save to publish the new order.</p>
        </div>
    </section>
    </div>

    <div class="tab-pane fade {{ $activeSettingsTab === 'social' ? 'show active' : '' }}" id="social-pane" role="tabpanel" aria-labelledby="social-tab">
    <section class="panel settings-section mb-3" id="social">
        <div class="panel-head"><span class="section-icon"><i class="fa-solid fa-share-nodes"></i></span><h2 class="me-auto mb-0">Social profiles</h2><button class="btn btn-sm btn-outline-primary" type="button" data-add-template="social-row-template" data-target="social-links" data-next="{{ $nextSocialIndex }}"><i class="fa-solid fa-plus me-1"></i>Add profile</button></div>
        <div class="panel-body">
            <p class="settings-help">Add the profile address you want visitors to follow. Leave a row empty to remove it.</p>
            <div id="social-links">
                @foreach ($socialLinks as $index => $social)
                    <div class="settings-row row g-2 align-items-end">
                        <div class="col-md-4"><label class="form-label">Profile name</label><input class="form-control" name="social_links[{{ $index }}][label]" value="{{ $social['label'] ?? '' }}" placeholder="Instagram"></div>
                        <div class="col-md-7"><label class="form-label">Profile URL</label><input class="form-control" type="url" name="social_links[{{ $index }}][url]" value="{{ $social['url'] ?? '' }}" placeholder="https://instagram.com/your-account"></div>
                        <div class="col-md-1"><button class="btn btn-light text-danger w-100" type="button" data-remove-row title="Remove profile"><i class="fa-solid fa-trash"></i></button></div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    </div>

    <div class="tab-pane fade {{ $activeSettingsTab === 'footer' ? 'show active' : '' }}" id="footer-pane" role="tabpanel" aria-labelledby="footer-tab">
    <section class="panel settings-section mb-3" id="footer">
        <div class="panel-head"><span class="section-icon"><i class="fa-solid fa-shoe-prints"></i></span><h2 class="me-auto mb-0">Footer content</h2><button class="btn btn-sm btn-outline-primary" type="button" data-add-template="footer-column-template" data-target="footer-columns" data-next="{{ $nextFooterIndex }}"><i class="fa-solid fa-plus me-1"></i>Add link group</button></div>
        <div class="panel-body">
            <div class="row g-3 mb-4">
                <x-admin.field name="footer_about" label="Footer introduction" type="textarea" rows="4" :value="$settings['footer_about']" data-rich-editor col="col-12" />
                <x-admin.field name="footer_copyright" label="Copyright line" :value="$settings['footer_copyright']" col="col-md-8" help="Leave empty to show the website name and current year." />
            </div>
            <div id="footer-columns" class="d-grid gap-3">
                @foreach ($footerColumns as $columnIndex => $column)
                    @php $nextFooterLinkIndex = !empty($column['links']) ? max(array_keys($column['links'])) + 1 : 0; @endphp
                    <div class="settings-row footer-column" data-column-index="{{ $columnIndex }}" data-next-link="{{ $nextFooterLinkIndex }}">
                        <div class="row g-2 align-items-end mb-3">
                            <div class="col-md-10"><label class="form-label">Link group heading</label><input class="form-control" name="footer_columns[{{ $columnIndex }}][title]" value="{{ $column['title'] ?? '' }}" placeholder="Company"></div>
                            <div class="col-md-2"><button class="btn btn-light text-danger w-100" type="button" data-remove-row><i class="fa-solid fa-trash me-1"></i>Remove group</button></div>
                        </div>
                        <div class="footer-links d-grid gap-2">
                            @foreach (($column['links'] ?? []) as $linkIndex => $link)
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-5"><label class="form-label">Link label</label><input class="form-control" name="footer_columns[{{ $columnIndex }}][links][{{ $linkIndex }}][label]" value="{{ $link['label'] ?? '' }}" placeholder="About us"></div>
                                    <div class="col-md-6"><label class="form-label">Page address</label><input class="form-control" name="footer_columns[{{ $columnIndex }}][links][{{ $linkIndex }}][url]" value="{{ $link['url'] ?? '' }}" placeholder="/about"></div>
                                    <div class="col-md-1"><button class="btn btn-light text-danger w-100" type="button" data-remove-row title="Remove link"><i class="fa-solid fa-xmark"></i></button></div>
                                </div>
                            @endforeach
                        </div>
                        <button class="btn btn-sm btn-outline-secondary mt-3" type="button" data-add-footer-link><i class="fa-solid fa-plus me-1"></i>Add footer link</button>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    </div>

    <div class="tab-pane fade {{ $activeSettingsTab === 'seo' ? 'show active' : '' }}" id="seo-pane" role="tabpanel" aria-labelledby="seo-tab">
    <section class="panel settings-section mb-3" id="seo">
        <div class="panel-head"><span class="section-icon"><i class="fa-solid fa-magnifying-glass"></i></span><h2 class="me-auto mb-0">Search appearance</h2></div>
        <div class="panel-body">
            <div class="row g-3 mb-4">
                <x-admin.field name="seo_title" label="Default page title" :value="$settings['seo']['title'] ?? ''" col="col-md-6" />
                <x-admin.field name="seo_description" label="Default description" type="textarea" rows="2" :value="$settings['seo']['description'] ?? ''" col="col-md-12" help="Aim for a concise, accurate summary (up to 320 characters)." />
            </div>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div><h3 class="h6 mb-1">Page-specific overrides</h3><div class="settings-help">Use exact paths such as /about or /contact.</div></div>
                <button class="btn btn-sm btn-outline-primary" type="button" data-add-template="seo-row-template" data-target="seo-routes" data-next="{{ $nextSeoIndex }}"><i class="fa-solid fa-plus me-1"></i>Add page</button>
            </div>
            <div id="seo-routes" class="d-grid gap-2">
                @foreach ($seoRoutes as $index => $route)
                    <div class="settings-row row g-2 align-items-end">
                        <div class="col-md-3"><label class="form-label">Page path</label><input class="form-control" name="seo_routes[{{ $index }}][path]" value="{{ $route['path'] ?? '' }}" placeholder="/about"></div>
                        <div class="col-md-3"><label class="form-label">Page title</label><input class="form-control" name="seo_routes[{{ $index }}][title]" value="{{ $route['title'] ?? '' }}"></div>
                        <div class="col-md-5"><label class="form-label">Description</label><input class="form-control" name="seo_routes[{{ $index }}][description]" value="{{ $route['description'] ?? '' }}"></div>
                        <div class="col-md-1"><button class="btn btn-light text-danger w-100" type="button" data-remove-row title="Remove page"><i class="fa-solid fa-trash"></i></button></div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    </div>
    </div>
    <div class="d-flex justify-content-end mt-3">
        <button class="btn btn-brand px-4"><i class="fa-solid fa-floppy-disk me-1"></i>Save website settings</button>
    </div>
</form>

<template id="social-row-template">
    <div class="settings-row row g-2 align-items-end">
        <div class="col-md-4"><label class="form-label">Profile name</label><input class="form-control" name="social_links[__INDEX__][label]" placeholder="Instagram"></div>
        <div class="col-md-7"><label class="form-label">Profile URL</label><input class="form-control" type="url" name="social_links[__INDEX__][url]" placeholder="https://instagram.com/your-account"></div>
        <div class="col-md-1"><button class="btn btn-light text-danger w-100" type="button" data-remove-row title="Remove profile"><i class="fa-solid fa-trash"></i></button></div>
    </div>
</template>
<template id="footer-column-template">
    <div class="settings-row footer-column" data-column-index="__COLUMN__" data-next-link="1">
        <div class="row g-2 align-items-end mb-3">
            <div class="col-md-10"><label class="form-label">Link group heading</label><input class="form-control" name="footer_columns[__COLUMN__][title]" placeholder="Company"></div>
            <div class="col-md-2"><button class="btn btn-light text-danger w-100" type="button" data-remove-row><i class="fa-solid fa-trash me-1"></i>Remove group</button></div>
        </div>
        <div class="footer-links d-grid gap-2">
            <div class="row g-2 align-items-end">
                <div class="col-md-5"><label class="form-label">Link label</label><input class="form-control" name="footer_columns[__COLUMN__][links][0][label]" placeholder="About us"></div>
                <div class="col-md-6"><label class="form-label">Page address</label><input class="form-control" name="footer_columns[__COLUMN__][links][0][url]" placeholder="/about"></div>
                <div class="col-md-1"><button class="btn btn-light text-danger w-100" type="button" data-remove-row title="Remove link"><i class="fa-solid fa-xmark"></i></button></div>
            </div>
        </div>
        <button class="btn btn-sm btn-outline-secondary mt-3" type="button" data-add-footer-link><i class="fa-solid fa-plus me-1"></i>Add footer link</button>
    </div>
</template>
<template id="seo-row-template">
    <div class="settings-row row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label">Page path</label><input class="form-control" name="seo_routes[__INDEX__][path]" placeholder="/about"></div>
        <div class="col-md-3"><label class="form-label">Page title</label><input class="form-control" name="seo_routes[__INDEX__][title]"></div>
        <div class="col-md-5"><label class="form-label">Description</label><input class="form-control" name="seo_routes[__INDEX__][description]"></div>
        <div class="col-md-1"><button class="btn btn-light text-danger w-100" type="button" data-remove-row title="Remove page"><i class="fa-solid fa-trash"></i></button></div>
    </div>
</template>
@endsection

@push('scripts')
<template id="footer-link-template">
    <div class="row g-2 align-items-end">
        <div class="col-md-5"><label class="form-label">Link label</label><input class="form-control" name="footer_columns[__COLUMN__][links][__LINK__][label]" placeholder="About us"></div>
        <div class="col-md-6"><label class="form-label">Page address</label><input class="form-control" name="footer_columns[__COLUMN__][links][__LINK__][url]" placeholder="/about"></div>
        <div class="col-md-1"><button class="btn btn-light text-danger w-100" type="button" data-remove-row title="Remove link"><i class="fa-solid fa-xmark"></i></button></div>
    </div>
</template>
<script>
    (function () {
        const preview = document.getElementById('theme-preview');
        const apply = (key, value) => preview && preview.style.setProperty('--p-' + key, value);
        const adminVars = {
            brand: '--brand',
            brand_dark: '--brand-dark',
            brand_deep: '--brand-deep',
            accent: '--accent',
            accent_dark: '--accent-dark'
        };
        const applyAdminTheme = (key, value) => {
            if (adminVars[key]) document.documentElement.style.setProperty(adminVars[key], value);
        };
        document.querySelectorAll('[data-theme-key]').forEach((input) => {
            const key = input.dataset.themeKey;
            const hex = document.querySelector('[data-theme-hex="' + key + '"]');
            apply(key, input.value);
            applyAdminTheme(key, input.value);
            input.addEventListener('input', () => { apply(key, input.value); applyAdminTheme(key, input.value); if (hex) hex.value = input.value; });
            hex?.addEventListener('input', () => {
                if (/^#[0-9a-fA-F]{6}$/.test(hex.value)) { input.value = hex.value; apply(key, hex.value); applyAdminTheme(key, hex.value); }
            });
        });
        const list = document.getElementById('home-sections');
        const renumber = () => {
            [...list.children].forEach((row, i) => {
                row.querySelector('.num').textContent = i + 1;
                row.querySelectorAll('input[name^="home_sections["]').forEach((el) => {
                    el.name = el.name.replace(/home_sections\[\d+\]/, 'home_sections[' + i + ']');
                });
            });
        };
        list?.addEventListener('click', (event) => {
            const btn = event.target.closest('[data-move]');
            if (!btn) return;
            const row = btn.closest('.section-order-row');
            const dir = Number(btn.dataset.move);
            if (dir < 0 && row.previousElementSibling) row.parentNode.insertBefore(row, row.previousElementSibling);
            if (dir > 0 && row.nextElementSibling) row.parentNode.insertBefore(row.nextElementSibling, row);
            renumber();
        });
    })();
    document.addEventListener('click', (event) => {
        const addButton = event.target.closest('[data-add-template]');
        if (addButton) {
            const template = document.getElementById(addButton.dataset.addTemplate);
            const target = document.getElementById(addButton.dataset.target);
            const index = Number(addButton.dataset.next || 0);
            if (template && target) {
                target.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', index).replaceAll('__COLUMN__', index));
                addButton.dataset.next = String(index + 1);
            }
        }

        const addFooterLink = event.target.closest('[data-add-footer-link]');
        if (addFooterLink) {
            const column = addFooterLink.closest('.footer-column');
            const links = column?.querySelector('.footer-links');
            const template = document.getElementById('footer-link-template');
            if (column && links && template) {
                const linkIndex = Number(column.dataset.nextLink || 0);
                const columnIndex = Number(column.dataset.columnIndex || 0);
                const html = template.innerHTML.replaceAll('__COLUMN__', columnIndex).replaceAll('__LINK__', linkIndex);
                links.insertAdjacentHTML('beforeend', html);
                column.dataset.nextLink = String(linkIndex + 1);
            }
        }

        const removeButton = event.target.closest('[data-remove-row]');
        if (removeButton) {
            const footerLink = removeButton.closest('.footer-links .row');
            if (footerLink) footerLink.remove();
            else removeButton.closest('.settings-row, .footer-column')?.remove();
        }
    });
</script>
@endpush
