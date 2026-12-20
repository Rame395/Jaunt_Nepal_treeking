@php
    $adminBrand = \App\Models\SiteSetting::current()->publicSettings();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin login · Jaunt Nepal</title>
    <link rel="icon" href="{{ $adminBrand['favicon'] ?: $adminBrand['logo'] }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    @include('admin.partials.styles')
    <style>
        body { display: grid; min-height: 100vh; place-items: center; background: linear-gradient(135deg, var(--brand-deep), var(--brand) 70%, var(--brand-dark)); }
        .login-card { width: min(420px, 92vw); padding: 34px; border-radius: 18px; background: #fff; box-shadow: 0 24px 60px rgb(0 0 0 / 25%); }
        .login-logo { display: block; width: 120px; height: 120px; margin: 0 auto 1rem; object-fit: contain; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="text-center mb-4">
        <img class="login-logo" src="{{ $adminBrand['logo'] }}" alt="{{ $adminBrand['site_name'] }} logo">
        <h1 class="h4 fw-bold mb-1">Jaunt Nepal Admin</h1>
        <p class="text-secondary small mb-0">Sign in to manage treks, bookings and users.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.login') }}" class="d-grid gap-3">
        @csrf
        <div>
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
        </div>
        <div>
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small" for="remember">Remember me</label>
        </div>
        <button class="btn btn-brand py-2 fw-semibold">Sign in</button>
    </form>
</div>
</body>
</html>
