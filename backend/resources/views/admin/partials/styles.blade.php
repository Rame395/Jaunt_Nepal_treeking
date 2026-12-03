<style>
    :root { --brand: #0b3f80; --brand-dark: #082f61; --accent: #f2b632; --ink: #132d4b; --muted: #667789; --page: #f4f7fb; --line: #e5eaf2; }
    body { font-family: Inter, system-ui, sans-serif; color: var(--ink); background: var(--page); }
    a { color: var(--brand); }
    .btn-brand { color: #fff; background: var(--brand); border-color: var(--brand); }
    .btn-brand:hover { color: #fff; background: var(--brand-dark); border-color: var(--brand-dark); }
    .admin-shell { display: flex; min-height: 100vh; }
    .sidebar { position: sticky; top: 0; display: flex; flex-direction: column; width: 250px; height: 100vh; padding: 18px 14px; overflow-y: auto; color: #c9d6e8; background: var(--brand-dark); flex-shrink: 0; }
    .sidebar-brand { display: flex; align-items: center; gap: 10px; margin: 0 6px 18px; color: #fff; font-weight: 700; text-decoration: none; }
    .sidebar-brand small { display: block; color: #9fb3cf; font-size: .72rem; font-weight: 500; }
    .sidebar-logo { width: 40px; height: 40px; padding: 3px; border-radius: 10px; object-fit: contain; background: #fff; }
    .brand-mark { display: grid; width: 38px; height: 38px; place-items: center; border-radius: 10px; color: var(--brand-dark); background: var(--accent); }
    .nav-group { margin: 16px 10px 6px; color: #7f97b8; font-size: .7rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; }
    .side-link { display: flex; align-items: center; gap: 12px; padding: 9px 12px; border-radius: 9px; color: #c9d6e8; font-size: .92rem; text-decoration: none; }
    .side-link i { width: 18px; text-align: center; opacity: .85; }
    .side-link:hover { color: #fff; background: rgb(255 255 255 / 7%); }
    .side-link.active { color: #fff; background: rgb(255 255 255 / 13%); font-weight: 600; }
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
    .status-confirmed, .status-in_progress { color: #0b3f80; background: #e3edfa; }
    .status-completed, .status-quoted { color: #1d6b3a; background: #e3f5e9; }
    .status-cancelled, .status-closed { color: #7a2630; background: #fbe7ea; }
    .form-label { font-size: .85rem; font-weight: 600; }
    .form-text { font-size: .78rem; }
    .img-preview { max-width: 100%; max-height: 160px; border-radius: 10px; object-fit: cover; }
    .settings-row { padding: 14px; border: 1px solid var(--line); border-radius: 12px; background: #fff; }
    .unread td { font-weight: 600; }
    @media (max-width: 991.98px) {
        .sidebar { position: fixed; z-index: 30; left: -260px; transition: left .2s; }
        .sidebar.open { left: 0; }
        .content, .topbar { padding-left: 16px; padding-right: 16px; }
    }
</style>
