@php
    // The admin panel follows the same colours as the website (Site settings -> Theme).
    $adminTheme = \App\Models\SiteSetting::mergeTheme(\App\Models\SiteSetting::current()->settings['theme'] ?? []);
@endphp
<style>
    :root { --brand: {{ $adminTheme['brand'] }}; --brand-dark: {{ $adminTheme['brand_dark'] }}; --brand-deep: {{ $adminTheme['brand_deep'] }}; --brand-soft: color-mix(in srgb, {{ $adminTheme['brand'] }} 10%, white); --accent: {{ $adminTheme['accent'] }}; --accent-dark: {{ $adminTheme['accent_dark'] }}; --ink: {{ $adminTheme['brand'] }}; --muted: #66726a; --page: #f5f7f3; --line: #e2e8e4; }
    body { font-family: Inter, system-ui, sans-serif; color: var(--ink); background: var(--page); }
    a { color: var(--brand); }
    .btn-brand { color: #fff; background: var(--brand); border-color: var(--brand); }
    .btn-brand:hover { color: #fff; background: var(--brand-dark); border-color: var(--brand-dark); }
    .admin-shell { display: flex; min-height: 100vh; }
    .sidebar { position: sticky; top: 0; display: flex; flex-direction: column; width: 256px; height: 100vh; padding: 18px 14px; overflow-y: auto; color: rgb(255 255 255 / 78%); background: linear-gradient(180deg, var(--brand), var(--brand-deep)); flex-shrink: 0; scrollbar-width: thin; }
    .sidebar-brand { display: flex; align-items: center; gap: 10px; margin: 0 6px 18px; color: #fff; font-weight: 700; text-decoration: none; }
    .sidebar-brand small { display: block; color: rgb(255 255 255 / 60%); font-size: .72rem; font-weight: 500; }
    .sidebar-logo { width: 40px; height: 40px; padding: 3px; border-radius: 10px; object-fit: contain; background: #fff; }
    .brand-mark { display: grid; width: 38px; height: 38px; place-items: center; border-radius: 10px; color: var(--brand-dark); background: var(--accent); }
    .nav-group { margin: 16px 10px 6px; color: var(--accent); font-size: .7rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; }
    .side-link { display: flex; align-items: center; gap: 12px; padding: 9px 12px; border-radius: 9px; color: rgb(255 255 255 / 78%); font-size: .92rem; text-decoration: none; transition: background .15s, color .15s, transform .15s; }
    .side-link i { width: 18px; text-align: center; opacity: .85; }
    .side-link:hover { color: #fff; background: rgb(255 255 255 / 9%); transform: translateX(2px); }
    .side-link.active { color: #fff; background: rgb(255 255 255 / 14%); box-shadow: inset 3px 0 0 var(--accent); font-weight: 600; }
    .side-badge { margin-left: auto; padding: 1px 8px; border-radius: 99px; color: var(--brand-dark); background: var(--accent); font-size: .72rem; font-weight: 700; }
    .view-site { margin-top: auto; border-top: 1px solid rgb(255 255 255 / 10%); border-radius: 0; padding-top: 14px; }
    .main { flex: 1; min-width: 0; }
    .topbar { position: sticky; top: 0; z-index: 10; display: flex; align-items: center; gap: 12px; padding: 14px 28px; border-bottom: 1px solid var(--line); background: rgb(255 255 255 / 92%); backdrop-filter: blur(6px); }
    .page-title { margin: 0; font-size: 1.2rem; font-weight: 700; }
    .content { padding: 26px 28px 40px; }
    .avatar-sm { display: grid; width: 32px; height: 32px; place-items: center; border-radius: 50%; color: #fff; background: var(--brand); font-size: .85rem; font-weight: 700; }
    .panel { border: 1px solid var(--line); border-radius: 14px; background: #fff; box-shadow: 0 6px 18px rgb(15 23 42 / 4%); }
    .panel-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 16px 20px; border-bottom: 1px solid var(--line); }
    .panel-head h2 { margin: 0; font-size: 1rem; font-weight: 700; }
    .panel-body { padding: 20px; }
    .stat-card { display: flex; align-items: center; gap: 14px; padding: 18px; }
    .stat-icon { display: grid; width: 48px; height: 48px; place-items: center; border-radius: 12px; font-size: 1.15rem; }
    .stat-card .num { font-size: 1.45rem; font-weight: 700; line-height: 1.1; }
    .stat-card .lbl { color: var(--muted); font-size: .82rem; }
    .dashboard-brand { display: flex; align-items: center; gap: 16px; padding: 18px 22px; }
    .dashboard-brand img { width: 58px; height: 58px; object-fit: contain; border-radius: 12px; background: #f4f7fb; }
    @media (max-width: 575.98px) { .dashboard-brand { align-items: flex-start; flex-wrap: wrap; } .dashboard-brand > div:last-child { width: 100%; margin-left: 0 !important; } }
    .table { margin: 0; }
    .table > :not(caption) > * > * { padding: .75rem 1rem; }
    .table thead th { color: var(--muted); background: #f8fafd; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
    .thumb { width: 56px; height: 40px; border-radius: 6px; object-fit: cover; background: #eef2f7; }
    .status { display: inline-block; padding: 3px 10px; border-radius: 99px; font-size: .75rem; font-weight: 600; text-transform: capitalize; }
    .status-pending, .status-new { color: #8a5a00; background: #fff4d6; }
    .status-confirmed, .status-in_progress { color: #243010; background: #eef2df; }
    .status-completed, .status-quoted { color: #1d6b3a; background: #e3f5e9; }
    .status-cancelled, .status-closed { color: #8a1f1f; background: #fde8e8; }
    .form-label { font-size: .85rem; font-weight: 600; }
    .form-text { font-size: .78rem; }
    .img-preview { max-width: 100%; max-height: 160px; border-radius: 10px; object-fit: cover; }
    .settings-row { padding: 14px; border: 1px solid var(--line); border-radius: 12px; background: #fff; }
    .unread td { font-weight: 600; }
    .table-responsive-auto { overflow-x: auto; }
    .panel .table { min-width: 560px; }
    .panel { overflow: hidden; }
    .form-control:focus, .form-select:focus { border-color: var(--accent); box-shadow: 0 0 0 .2rem color-mix(in srgb, var(--accent) 25%, transparent); }
    .btn-outline-primary { --bs-btn-color: var(--brand); --bs-btn-border-color: var(--brand); --bs-btn-hover-bg: var(--brand); --bs-btn-hover-border-color: var(--brand); --bs-btn-active-bg: var(--brand); }
    .nav-pills .nav-link.active { background: var(--brand); }
    @media (max-width: 991.98px) {
        .sidebar { position: fixed; z-index: 30; left: -260px; transition: left .2s; }
        .sidebar.open { left: 0; }
        .content, .topbar { padding-left: 16px; padding-right: 16px; }
    }
</style>
