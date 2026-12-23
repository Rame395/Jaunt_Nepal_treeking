@php
    $adminBrand = \App\Models\SiteSetting::current()->publicSettings();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Jaunt Nepal Admin</title>
    <link rel="icon" href="{{ $adminBrand['favicon'] ?: $adminBrand['logo'] }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    @include('admin.partials.styles')
    @stack('head')
</head>
<body>
@php
    $nav = [
        ['Overview', [
            ['admin.dashboard', 'fa-gauge-high', 'Dashboard', null],
        ]],
        ['Customers', [
            ['admin.bookings.index', 'fa-calendar-check', 'Bookings', \App\Models\Booking::where('status', 'pending')->count()],
            ['admin.trip-requests.index', 'fa-route', 'Trip requests', \App\Models\TripRequest::where('status', 'new')->count()],
            ['admin.messages.index', 'fa-envelope', 'Messages', \App\Models\ContactMessage::whereNull('read_at')->count()],
            ['admin.users.index', 'fa-users', 'Users', null],
        ]],
        ['Website content', [
            ['admin.hero-slides.index', 'fa-images', 'Hero section', null],
            ['admin.associations.index', 'fa-handshake', 'Associations', null],
            ['admin.categories.index', 'fa-layer-group', 'Categories', null],
            ['admin.treks.index', 'fa-mountain', 'Treks', null],
            ['admin.regions.index', 'fa-map-location-dot', 'Regions', null],
            ['admin.tours.index', 'fa-map-location-dot', 'Tours', null],
            ['admin.activities.index', 'fa-person-hiking', 'Activities', null],
            ['admin.destinations.index', 'fa-earth-asia', 'Destinations', null],
            ['admin.guides.index', 'fa-id-badge', 'Guides', null],
            ['admin.posts.index', 'fa-newspaper', 'Blog posts', null],
            ['admin.testimonials.index', 'fa-star', 'Reviews', \App\Models\Testimonial::where('source', 'website')->where('is_active', false)->count()],
            ['admin.faqs.index', 'fa-circle-question', 'FAQs', null],
            ['admin.pages.index', 'fa-file-lines', 'Pages', null],
            ['admin.menus.edit', 'fa-bars-staggered', 'Navigation menu', null],
            ['admin.settings.edit', 'fa-sliders', 'Site settings', null],
        ]],
    ];
@endphp

<div class="admin-shell">
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <img class="sidebar-logo" src="{{ $adminBrand['logo'] }}" alt="">
            <span>{{ $adminBrand['site_name'] }}<small>Admin panel</small></span>
        </a>
        <nav>
            @foreach ($nav as [$group, $items])
                <div class="nav-group">{{ $group }}</div>
                @foreach ($items as [$route, $icon, $label, $badge])
                    @php $base = \Illuminate\Support\Str::beforeLast($route, '.'); @endphp
                    <a href="{{ route($route) }}"
                       class="side-link {{ request()->routeIs($route) || ($base !== 'admin' && request()->routeIs($base.'.*')) ? 'active' : '' }}">
                        <i class="fa-solid {{ $icon }}"></i>
                        <span>{{ $label }}</span>
                        @if ($badge)
                            <span class="side-badge">{{ $badge }}</span>
                        @endif
                    </a>
                @endforeach
            @endforeach
        </nav>
        <a href="{{ config('frontend.url') }}" target="_blank" class="side-link view-site">
            <i class="fa-solid fa-arrow-up-right-from-square"></i><span>View website</span>
        </a>
    </aside>

    <div class="main">
        <header class="topbar">
            <button class="btn btn-light d-lg-none" type="button" onclick="document.getElementById('sidebar').classList.toggle('open')">
                <i class="fa-solid fa-bars"></i>
            </button>
            <h1 class="page-title">@yield('title', 'Dashboard')</h1>
            <div class="ms-auto d-flex align-items-center gap-3">
                <span class="d-none d-sm-flex align-items-center gap-2">
                    <span class="avatar-sm">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="small fw-semibold">{{ auth()->user()->name }}</span>
                </span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-right-from-bracket me-1"></i>Logout</button>
                </form>
            </div>
        </header>

        <main class="content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show"><i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show"><i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Please fix the following:</strong>
                    <ul class="mb-0 mt-1">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tinymce@7.6.1/tinymce.min.js"></script>
<script>
    if (window.tinymce) {
        tinymce.init({
            selector: 'textarea[data-rich-editor]',
            license_key: 'gpl',
            height: 440,
            menubar: 'file edit view insert format tools table',
            plugins: 'advlist autolink lists link image table code preview fullscreen wordcount searchreplace visualblocks charmap',
            toolbar: 'undo redo | blocks fontsize | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright | bullist numlist | outdent indent | link image table | removeformat | visualblocks code preview fullscreen',
            toolbar_mode: 'sliding',
            branding: false,
            promotion: false,
            image_title: true,
            image_description: true,
            image_dimensions: true,
            image_uploadtab: true,
            automatic_uploads: true,
            images_upload_handler: (blobInfo, progress) => new Promise((resolve, reject) => {
                const request = new XMLHttpRequest();
                request.open('POST', @json(route('admin.content-images.store')));
                request.withCredentials = true;
                request.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').content);
                request.setRequestHeader('Accept', 'application/json');
                request.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                request.upload.onprogress = event => {
                    if (event.lengthComputable) progress(event.loaded / event.total * 100);
                };
                request.onload = () => {
                    if (request.status < 200 || request.status >= 300) {
                        reject(`Image upload failed (${request.status}). Check the file and try again.`);
                        return;
                    }
                    try {
                        const result = JSON.parse(request.responseText);
                        if (typeof result.location !== 'string') throw new Error('Missing image URL.');
                        resolve(result.location);
                    } catch (error) {
                        reject(`Image upload failed: ${error.message}`);
                    }
                };
                request.onerror = () => reject('Image upload failed. Check your connection and try again.');
                const formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());
                request.send(formData);
            }),
            link_default_target: '_blank',
            table_default_attributes: { border: '1' },
            content_style: 'body { font-family: Inter, Arial, sans-serif; font-size: 15px; line-height: 1.65; } table { width: 100%; border-collapse: collapse; } td, th { border: 1px solid #d5deeb; padding: 8px; } img { max-width: 100%; height: auto; }',
            setup(editor) {
                editor.on('change input undo redo', () => editor.save());
            }
        });
    }
</script>
<script>
    // Ask before deleting anything.
    document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => {
        if (!confirm(f.dataset.confirm)) e.preventDefault();
    }));
    // Live preview for image inputs.
    document.querySelectorAll('input[type=file][data-preview]').forEach(input => input.addEventListener('change', () => {
        const img = document.getElementById(input.dataset.preview);
        if (img && input.files[0]) { img.src = URL.createObjectURL(input.files[0]); img.classList.remove('d-none'); }
    }));
    document.querySelectorAll('form').forEach(form => {
        let resubmitting = false;
        form.addEventListener('submit', event => {
            if (resubmitting) {
                resubmitting = false;
                return;
            }
            if (!window.tinymce) return;
            const editors = window.tinymce.get().filter(editor => form.contains(editor.getElement()));
            if (!editors.length) return;

            event.preventDefault();
            const submitter = event.submitter?.form === form ? event.submitter : null;
            Promise.all(editors.map(editor => editor.uploadImages()))
                .then(() => {
                    window.tinymce.triggerSave();
                    window.setTimeout(() => {
                        resubmitting = true;
                        try {
                            if (submitter) form.requestSubmit(submitter);
                            else form.requestSubmit();
                        } catch (error) {
                            window.alert(`Could not submit the form. ${error.message || 'Please try again.'}`);
                        } finally {
                            resubmitting = false;
                        }
                    }, 0);
                })
                .catch(error => {
                    window.alert(`Could not upload editor images. ${error.message || 'Please try again.'}`);
                });
        });
    });
</script>
@stack('scripts')
</body>
</html>
