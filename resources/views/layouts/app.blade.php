<!DOCTYPE html>
<html lang="es" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare — Sistema Farmacéutico</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* ── Design Tokens ─────────────────────────────────── */
        :root {
            --bg-base:        #0a0f1e;
            --bg-surface:     #0f1629;
            --bg-elevated:    #151e38;
            --bg-glass:       rgba(255,255,255,0.04);
            --bg-glass-hover: rgba(255,255,255,0.07);
            --border-subtle:  rgba(255,255,255,0.07);
            --border-medium:  rgba(255,255,255,0.12);
            --border-accent:  rgba(20,184,166,0.4);

            --teal-400:  #2dd4bf;
            --teal-500:  #14b8a6;
            --teal-600:  #0d9488;
            --emerald:   #10b981;
            --blue-400:  #60a5fa;
            --amber-400: #fbbf24;
            --red-400:   #f87171;

            --text-primary:   #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted:     #475569;

            --sidebar-w: 260px;
            --navbar-h:  64px;
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;

            --shadow-glass: 0 4px 24px rgba(0,0,0,0.4), 0 1px 0 rgba(255,255,255,0.05) inset;
            --shadow-glow:  0 0 24px rgba(20,184,166,0.15);
            --transition:   all 0.2s cubic-bezier(0.4,0,0.2,1);
        }

        /* ── Light Mode ─────────────────────────────────────── */
        html.light {
            --bg-base:        #f1f5f9;
            --bg-surface:     #ffffff;
            --bg-elevated:    #f8fafc;
            --bg-glass:       rgba(0,0,0,0.03);
            --bg-glass-hover: rgba(0,0,0,0.05);
            --border-subtle:  rgba(0,0,0,0.08);
            --border-medium:  rgba(0,0,0,0.14);
            --border-accent:  rgba(13,148,136,0.4);
            --teal-400:  #0d9488;
            --teal-500:  #0f766e;
            --teal-600:  #115e59;
            --emerald:   #059669;
            --blue-400:  #2563eb;
            --amber-400: #d97706;
            --red-400:   #dc2626;
            --text-primary:   #0f172a;
            --text-secondary: #334155;
            --text-muted:     #64748b;
            --shadow-glass: 0 4px 24px rgba(0,0,0,0.06), 0 1px 0 rgba(0,0,0,0.04) inset;
            --shadow-glow:  0 0 24px rgba(13,148,136,0.1);
        }
        html.light body { background: var(--bg-base); }
        html.light body::before {
            background:
                radial-gradient(ellipse 800px 600px at 20% 10%, rgba(13,148,136,0.04) 0%, transparent 70%),
                radial-gradient(ellipse 600px 500px at 80% 80%, rgba(37,99,235,0.03) 0%, transparent 70%);
        }
        html.light .sidebar { background: #ffffff; border-color: rgba(0,0,0,0.08); }
        html.light .topbar  { background: #ffffff; border-color: rgba(0,0,0,0.08); }
        html.light .mc-card { background: #ffffff; border-color: rgba(0,0,0,0.08); }
        html.light .mc-table th { background: #f8fafc; color: #64748b; }
        html.light .mc-table td { color: #334155; }
        html.light .form-control-mc { background: #f8fafc; color: #0f172a; border-color: rgba(0,0,0,0.1); }
        html.light .form-control-mc:focus { border-color: #0d9488; }
        html.light input, html.light select, html.light textarea { background: #f8fafc; color: #0f172a; }
        html.light .stat-card { background: #ffffff; }
        html.light .mc-modal .modal-content { background: #ffffff; color: #0f172a; }
        html.light .logout-btn:hover { background: rgba(220,38,38,0.06); }
        html.light .nav-link-custom { color: #475569; }
        html.light .nav-link-custom:hover { background: rgba(0,0,0,0.04); color: #0f172a; }
        html.light .nav-link-custom.active { background: rgba(13,148,136,0.08); color: #0d9488; border-color: rgba(13,148,136,0.15); }
        html.light .brand-text h1 { color: #0f172a; }
        html.light .user-info p { color: #0f172a; }
        html.light .search-bar input { background: #f1f5f9; color: #0f172a; }
        html.light .alert-success { background: rgba(5,150,105,0.08); color: #065f46; border-color: rgba(5,150,105,0.2); }
        html.light .alert-error   { background: rgba(220,38,38,0.08); color: #991b1b; border-color: rgba(220,38,38,0.2); }
        html.light .alert-warning { background: rgba(217,119,6,0.08); color: #92400e; border-color: rgba(217,119,6,0.2); }
        html.light .alert-info    { background: rgba(37,99,235,0.08); color: #1e3a8a; border-color: rgba(37,99,235,0.2); }

        /* Theme toggle */
        .theme-toggle-app {
            display: flex; align-items: center; justify-content: center;
            width: 36px; height: 36px; border-radius: 10px;
            background: var(--bg-glass); border: 1px solid var(--border-subtle);
            cursor: pointer; transition: all 0.2s; color: var(--text-secondary);
            flex-shrink: 0;
        }
        .theme-toggle-app:hover { border-color: var(--border-medium); color: var(--text-primary); background: var(--bg-glass-hover); }
        .theme-toggle-app svg { width: 17px; height: 17px; }
        html.light .icon-app-moon { display: none; }
        html:not(.light) .icon-app-sun { display: none; }

        /* ── Base ───────────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; }

        body {
            background: var(--bg-base);
            color: var(--text-primary);
            font-family: 'Inter', system-ui, sans-serif;
            font-size: 15px;
            line-height: 1.6;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* animated mesh background */
        body::before {
            content: '';
            position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background:
                radial-gradient(ellipse 800px 600px at 20% 10%, rgba(20,184,166,0.06) 0%, transparent 70%),
                radial-gradient(ellipse 600px 500px at 80% 80%, rgba(96,165,250,0.05) 0%, transparent 70%),
                radial-gradient(ellipse 400px 400px at 50% 50%, rgba(16,185,129,0.03) 0%, transparent 70%);
        }

        /* ── Sidebar ────────────────────────────────────────── */
        .sidebar {
            position: fixed; top: 0; left: 0; bottom: 0;
            width: var(--sidebar-w);
            background: var(--bg-surface);
            border-right: 1px solid var(--border-subtle);
            z-index: 100;
            display: flex; flex-direction: column;
            transition: var(--transition);
        }

        .sidebar-brand {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-subtle);
            display: flex; align-items: center; gap: 12px;
            text-decoration: none;
        }
        .brand-icon {
            width: 36px; height: 36px; border-radius: var(--radius-sm);
            background: linear-gradient(135deg, var(--teal-500), var(--emerald));
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 0 16px rgba(20,184,166,0.3);
        }
        .brand-icon svg { width: 20px; height: 20px; color: #fff; }
        .brand-text h1 { font-size: 15px; font-weight: 700; color: var(--text-primary); margin: 0; line-height: 1.2; }
        .brand-text p  { font-size: 11px; color: var(--text-muted); margin: 0; letter-spacing: 0.05em; text-transform: uppercase; }

        /* user pill */
        .sidebar-user {
            margin: 12px 16px;
            padding: 12px 14px;
            background: var(--bg-glass);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-md);
            display: flex; align-items: center; gap: 10px;
        }
        .user-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: linear-gradient(135deg, var(--teal-600), var(--blue-400));
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 600; color: #fff; flex-shrink: 0;
        }
        .user-info p  { font-size: 13px; font-weight: 500; color: var(--text-primary); margin: 0; line-height: 1.2; }
        .user-info span { font-size: 11px; color: var(--text-muted); }
        .role-badge {
            margin-left: auto; padding: 2px 8px; border-radius: 20px; font-size: 10px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.05em;
        }
        .role-gerente  { background: rgba(20,184,166,0.15); color: var(--teal-400); border: 1px solid rgba(20,184,166,0.25); }
        .role-mostrador{ background: rgba(96,165,250,0.12); color: var(--blue-400); border: 1px solid rgba(96,165,250,0.2); }

        /* nav */
        .nav-section-label {
            padding: 16px 20px 6px;
            font-size: 10px; font-weight: 600; color: var(--text-muted);
            text-transform: uppercase; letter-spacing: 0.08em;
        }

        .nav-item { padding: 2px 12px; }
        .nav-link-custom {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: var(--radius-sm);
            color: var(--text-secondary); text-decoration: none;
            font-size: 14px; font-weight: 500;
            transition: var(--transition); position: relative;
        }
        .nav-link-custom svg { width: 18px; height: 18px; flex-shrink: 0; opacity: 0.7; }
        .nav-link-custom:hover {
            background: var(--bg-glass-hover);
            color: var(--text-primary);
        }
        .nav-link-custom:hover svg { opacity: 1; }
        .nav-link-custom.active {
            background: rgba(20,184,166,0.12);
            color: var(--teal-400);
            border: 1px solid rgba(20,184,166,0.2);
        }
        .nav-link-custom.active svg { opacity: 1; color: var(--teal-400); }
        .nav-link-custom.active::before {
            content: '';
            position: absolute; left: -12px; top: 50%; transform: translateY(-50%);
            width: 3px; height: 20px; background: var(--teal-500);
            border-radius: 0 3px 3px 0;
        }
        .nav-link-custom .nav-badge {
            margin-left: auto; padding: 1px 7px; border-radius: 20px;
            font-size: 10px; font-weight: 600; background: rgba(20,184,166,0.15); color: var(--teal-400);
        }

        .sidebar-footer {
            margin-top: auto; padding: 16px;
            border-top: 1px solid var(--border-subtle);
        }
        .logout-btn {
            width: 100%; display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: var(--radius-sm);
            background: transparent; border: 1px solid transparent;
            color: var(--text-secondary); font-size: 14px; font-weight: 500;
            cursor: pointer; transition: var(--transition);
        }
        .logout-btn svg { width: 18px; height: 18px; }
        .logout-btn:hover {
            background: rgba(248,113,113,0.08);
            border-color: rgba(248,113,113,0.2);
            color: var(--red-400);
        }

        /* ── Top bar (mobile) ───────────────────────────────── */
        .topbar {
            display: none;
            position: fixed; top: 0; left: 0; right: 0; height: var(--navbar-h);
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border-subtle);
            z-index: 200; padding: 0 16px;
            align-items: center; justify-content: space-between;
        }
        .topbar-brand { display: flex; align-items: center; gap: 10px; }
        .topbar-brand h2 { font-size: 16px; font-weight: 700; margin: 0; color: var(--text-primary); }
        .menu-toggle {
            width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;
            background: var(--bg-glass); border: 1px solid var(--border-subtle);
            border-radius: var(--radius-sm); cursor: pointer; color: var(--text-secondary);
        }

        /* ── Main content ───────────────────────────────────── */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            position: relative; z-index: 1;
        }

        .page-container {
            padding: 32px 40px;
            max-width: 1400px;
        }

        /* ── Alerts ─────────────────────────────────────────── */
        .alert-mc {
            display: flex; align-items: center; gap: 12px;
            padding: 14px 18px; border-radius: var(--radius-md);
            margin-bottom: 20px; font-size: 14px; font-weight: 500;
            animation: slideDown 0.25s ease-out;
            position: relative;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .alert-mc svg { width: 18px; height: 18px; flex-shrink: 0; }
        .alert-mc .close-btn {
            margin-left: auto; background: none; border: none; cursor: pointer;
            color: inherit; opacity: 0.6; padding: 0; line-height: 1;
            transition: opacity 0.15s;
        }
        .alert-mc .close-btn:hover { opacity: 1; }
        .alert-mc .close-btn svg { width: 16px; height: 16px; }

        .alert-success { background: rgba(16,185,129,0.1); color: #6ee7b7; border: 1px solid rgba(16,185,129,0.2); }
        .alert-error   { background: rgba(248,113,113,0.1); color: #fca5a5; border: 1px solid rgba(248,113,113,0.2); }
        .alert-warning { background: rgba(251,191,36,0.1);  color: #fcd34d; border: 1px solid rgba(251,191,36,0.2); }
        .alert-info    { background: rgba(96,165,250,0.1);  color: #93c5fd; border: 1px solid rgba(96,165,250,0.2); }

        /* ── Cards ──────────────────────────────────────────── */
        .mc-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-glass);
        }
        .mc-card-header {
            padding: 24px 28px 20px;
            border-bottom: 1px solid var(--border-subtle);
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
        }
        .mc-card-title {
            font-size: 18px; font-weight: 600; color: var(--text-primary); margin: 0;
        }
        .mc-card-body { padding: 24px 28px; }

        /* ── Stat cards ─────────────────────────────────────── */
        .stat-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-lg);
            padding: 20px 24px;
            position: relative; overflow: hidden;
            transition: var(--transition);
        }
        .stat-card:hover {
            border-color: var(--border-medium);
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow);
        }
        .stat-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px;
        }
        .stat-teal::before   { background: linear-gradient(90deg, var(--teal-500), transparent); }
        .stat-emerald::before{ background: linear-gradient(90deg, var(--emerald), transparent); }
        .stat-blue::before   { background: linear-gradient(90deg, var(--blue-400), transparent); }
        .stat-amber::before  { background: linear-gradient(90deg, var(--amber-400), transparent); }

        .stat-icon {
            width: 44px; height: 44px; border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center; margin-bottom: 16px;
        }
        .stat-icon svg { width: 22px; height: 22px; }
        .stat-icon-teal   { background: rgba(20,184,166,0.12); color: var(--teal-400); }
        .stat-icon-emerald{ background: rgba(16,185,129,0.12); color: var(--emerald); }
        .stat-icon-blue   { background: rgba(96,165,250,0.12); color: var(--blue-400); }
        .stat-icon-amber  { background: rgba(251,191,36,0.12); color: var(--amber-400); }

        .stat-value { font-size: 28px; font-weight: 700; color: var(--text-primary); margin: 0; line-height: 1; }
        .stat-label { font-size: 13px; color: var(--text-secondary); margin: 6px 0 0; }

        /* ── Buttons ────────────────────────────────────────── */
        .btn-mc {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 9px 18px; border-radius: var(--radius-sm);
            font-size: 14px; font-weight: 500; cursor: pointer;
            border: 1px solid transparent; transition: var(--transition);
            text-decoration: none; white-space: nowrap;
        }
        .btn-mc svg { width: 16px; height: 16px; }
        .btn-mc:active { transform: scale(0.97); }

        .btn-primary {
            background: linear-gradient(135deg, var(--teal-500), var(--teal-600));
            color: #fff; border-color: var(--teal-600);
            box-shadow: 0 0 16px rgba(20,184,166,0.2);
        }
        .btn-primary:hover { background: linear-gradient(135deg, var(--teal-400), var(--teal-500)); box-shadow: 0 0 24px rgba(20,184,166,0.3); color: #fff; }

        .btn-secondary {
            background: var(--bg-glass); color: var(--text-secondary);
            border-color: var(--border-medium);
        }
        .btn-secondary:hover { background: var(--bg-glass-hover); color: var(--text-primary); border-color: var(--border-medium); }

        .btn-danger {
            background: rgba(248,113,113,0.1); color: var(--red-400);
            border-color: rgba(248,113,113,0.25);
        }
        .btn-danger:hover { background: rgba(248,113,113,0.18); border-color: rgba(248,113,113,0.4); color: var(--red-400); }

        .btn-warning {
            background: rgba(251,191,36,0.1); color: var(--amber-400);
            border-color: rgba(251,191,36,0.25);
        }
        .btn-warning:hover { background: rgba(251,191,36,0.18); color: var(--amber-400); }

        .btn-info {
            background: rgba(96,165,250,0.1); color: var(--blue-400);
            border-color: rgba(96,165,250,0.25);
        }
        .btn-info:hover { background: rgba(96,165,250,0.18); color: var(--blue-400); }

        .btn-sm { padding: 6px 12px; font-size: 13px; }
        .btn-sm svg { width: 14px; height: 14px; }

        /* ── Table ──────────────────────────────────────────── */
        .mc-table { width: 100%; border-collapse: collapse; }
        .mc-table th {
            padding: 12px 16px; text-align: left;
            font-size: 11px; font-weight: 600; color: var(--text-muted);
            text-transform: uppercase; letter-spacing: 0.07em;
            border-bottom: 1px solid var(--border-subtle);
            background: var(--bg-elevated);
            white-space: nowrap;
        }
        .mc-table th:first-child { border-radius: var(--radius-sm) 0 0 0; }
        .mc-table th:last-child  { border-radius: 0 var(--radius-sm) 0 0; }
        .mc-table td {
            padding: 14px 16px; font-size: 14px; color: var(--text-secondary);
            border-bottom: 1px solid var(--border-subtle);
            transition: background 0.15s;
        }
        .mc-table tbody tr:hover td { background: var(--bg-glass); }
        .mc-table tbody tr:last-child td { border-bottom: none; }
        .mc-table td .cell-primary { color: var(--text-primary); font-weight: 500; }

        /* ── Badges ─────────────────────────────────────────── */
        .badge-mc {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 3px 10px; border-radius: 20px;
            font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em;
        }
        .badge-mc::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
        .badge-teal    { background: rgba(20,184,166,0.12); color: var(--teal-400); }
        .badge-blue    { background: rgba(96,165,250,0.12); color: var(--blue-400); }
        .badge-emerald { background: rgba(16,185,129,0.12); color: var(--emerald); }
        .badge-amber   { background: rgba(251,191,36,0.12); color: var(--amber-400); }
        .badge-red     { background: rgba(248,113,113,0.12); color: var(--red-400); }

        /* ── Forms ──────────────────────────────────────────── */
        .form-group { margin-bottom: 20px; }
        .form-label-mc {
            display: block; margin-bottom: 6px;
            font-size: 13px; font-weight: 500; color: var(--text-secondary);
        }
        .form-label-mc .required { color: var(--red-400); margin-left: 3px; }

        .form-control-mc {
            width: 100%; padding: 10px 14px;
            background: var(--bg-elevated);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-sm);
            color: var(--text-primary); font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: var(--transition); outline: none;
        }
        .form-control-mc:hover { border-color: var(--border-medium); }
        .form-control-mc:focus {
            border-color: var(--teal-500);
            box-shadow: 0 0 0 3px rgba(20,184,166,0.12);
        }
        .form-control-mc::placeholder { color: var(--text-muted); }
        .form-control-mc option { background: var(--bg-elevated); color: var(--text-primary); }
        textarea.form-control-mc { resize: vertical; min-height: 100px; }
        select.form-control-mc { cursor: pointer; }

        .form-helper { font-size: 12px; color: var(--text-muted); margin-top: 5px; }
        .form-error  { font-size: 12px; color: var(--red-400); margin-top: 5px; display: flex; align-items: center; gap: 4px; }
        .form-error svg { width: 13px; height: 13px; }

        /* ── Page header ────────────────────────────────────── */
        .page-header {
            display: flex; align-items: flex-start; justify-content: space-between; gap: 16px;
            margin-bottom: 28px;
        }
        .page-header-info h2 {
            font-size: 22px; font-weight: 700; color: var(--text-primary); margin: 0 0 4px;
        }
        .page-header-info p { font-size: 14px; color: var(--text-muted); margin: 0; }

        /* ── Empty state ────────────────────────────────────── */
        .empty-state {
            padding: 64px 24px; text-align: center; color: var(--text-muted);
        }
        .empty-state svg { width: 48px; height: 48px; margin-bottom: 16px; opacity: 0.3; }
        .empty-state p { font-size: 14px; margin: 0; }

        /* ── Modal ──────────────────────────────────────────── */
        /* Fix modal z-index - must be above sidebar (100) and topbar (200) */
        .mc-modal { z-index: 1055 !important; }
        .modal-backdrop { z-index: 1050 !important; pointer-events: none !important; }
        .mc-modal .modal-dialog { pointer-events: all !important; }
        .mc-modal .modal-content {
            background: var(--bg-surface);
            border: 1px solid var(--border-medium);
            border-radius: var(--radius-lg);
            color: var(--text-primary);
            pointer-events: all !important;
            position: relative;
            z-index: 1056 !important;
        }
        .mc-modal .modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-subtle);
        }
        .mc-modal .modal-title { font-size: 16px; font-weight: 600; }
        .mc-modal .modal-body  { padding: 24px; }
        .mc-modal .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid var(--border-subtle);
            gap: 8px;
        }
        .mc-modal .btn-close { filter: invert(1) opacity(0.5); }
        .mc-modal .btn-close:hover { filter: invert(1) opacity(0.9); }

        /* ── Search bar ─────────────────────────────────────── */
        .search-bar {
            position: relative; max-width: 360px;
        }
        .search-bar svg {
            position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
            width: 16px; height: 16px; color: var(--text-muted); pointer-events: none;
        }
        .search-bar input {
            width: 100%; padding: 9px 14px 9px 38px;
            background: var(--bg-elevated);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-sm);
            color: var(--text-primary); font-size: 14px;
            transition: var(--transition); outline: none;
        }
        .search-bar input:focus { border-color: var(--teal-500); box-shadow: 0 0 0 3px rgba(20,184,166,0.1); }

        /* ── Mobile overlay ─────────────────────────────────── */
        .sidebar-overlay {
            display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6);
            z-index: 99; backdrop-filter: blur(4px);
        }

        /* ── Responsive ─────────────────────────────────────── */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                box-shadow: none;
            }
            .sidebar.open {
                transform: translateX(0);
                box-shadow: 20px 0 60px rgba(0,0,0,0.5);
            }
            .sidebar-overlay.open { display: block; }
            .topbar { display: flex; }
            .main-wrapper { margin-left: 0; padding-top: var(--navbar-h); }
            .page-container { padding: 20px 16px; }
        }

        @media (max-width: 576px) {
            .page-header { flex-direction: column; }
            .mc-table { font-size: 13px; }
            .mc-table th, .mc-table td { padding: 10px 12px; }
        }

        /* ── Misc utils ─────────────────────────────────────── */
        .divider { height: 1px; background: var(--border-subtle); margin: 8px 0; }
        .text-teal    { color: var(--teal-400) !important; }
        .text-muted-mc{ color: var(--text-muted); }
        .mono { font-family: 'JetBrains Mono', monospace; font-size: 13px; }

        /* ── Animations ─────────────────────────────────────── */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-12px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.96); }
            to   { opacity: 1; transform: scale(1); }
        }
        .mc-card {
            animation: fadeInUp 0.35s cubic-bezier(0.4,0,0.2,1) both;
        }
        .mc-card:nth-child(1) { animation-delay: 0.04s; }
        .mc-card:nth-child(2) { animation-delay: 0.08s; }
        .mc-card:nth-child(3) { animation-delay: 0.12s; }
        .mc-card:nth-child(4) { animation-delay: 0.16s; }
        .stat-card { animation: scaleIn 0.3s cubic-bezier(0.34,1.56,0.64,1) both; }
        .page-header { animation: fadeInLeft 0.3s ease both; }
        .alert-mc { animation: fadeInUp 0.25s ease both; }
        /* row hover shimmer */
        .mc-table tbody tr {
            transition: background 0.15s;
        }
        .mc-table tbody tr:hover td {
            background: var(--bg-glass-hover) !important;
        }
        /* nav link slide in */
        .nav-item { animation: fadeInLeft 0.25s ease both; }
        .nav-item:nth-child(1) { animation-delay: 0.05s; }
        .nav-item:nth-child(2) { animation-delay: 0.1s; }
        .nav-item:nth-child(3) { animation-delay: 0.15s; }
        .nav-item:nth-child(4) { animation-delay: 0.2s; }
        .nav-item:nth-child(5) { animation-delay: 0.25s; }
        /* button ripple */
        .btn-mc { position: relative; overflow: hidden; }
        .btn-mc::before {
            content: ''; position: absolute; inset: 0;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
            opacity: 0; transform: scale(0); transition: all 0.4s;
        }
        .btn-mc:active::before { opacity: 1; transform: scale(2); transition: 0s; }

        /* ── Bootstrap Modal Fix ────────────────────────────── */
        /* Ensure modals render above sidebar (z:100) and topbar (z:200) */
        .modal          { z-index: 1055 !important; }
        .modal-backdrop { z-index: 1054 !important; }
        /* When modal is open, sidebar must not overlap */
        body.modal-open .sidebar  { z-index: 1000 !important; }
        body.modal-open .topbar   { z-index: 1000 !important; }
    </style>
</head>
<body>

<!-- ── Sidebar ─────────────────────────────────────────────── -->
<aside class="sidebar" id="sidebar">

    <a href="{{ route('medicamentos.index') }}" class="sidebar-brand">
        <div class="brand-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
        </div>
        <div class="brand-text">
            <h1>MediCare</h1>
            <p>Sistema Farmacéutico</p>
        </div>
    </a>

    @auth
    <div class="sidebar-user">
        <div class="user-avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
        </div>
        <div class="user-info">
            <p>{{ auth()->user()->name }}</p>
            <span>{{ auth()->user()->email }}</span>
        </div>
        <span class="role-badge {{ auth()->user()->role === 'gerente' ? 'role-gerente' : 'role-mostrador' }}">
            {{ auth()->user()->role === 'gerente' ? 'Admin' : 'Staff' }}
        </span>
    </div>
    @endauth

    <nav style="flex:1; overflow-y:auto; padding-bottom: 8px;">
        <div class="nav-section-label">Principal</div>

        <div class="nav-item">
            <a href="{{ route('medicamentos.index') }}"
               class="nav-link-custom {{ request()->routeIs('medicamentos.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                </svg>
                Medicamentos
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('api.medicamentos') }}"
               class="nav-link-custom {{ request()->routeIs('api.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/>
                </svg>
                API Medicamentos
                <span class="nav-badge">FDA</span>
            </a>
        </div>

        @if(auth()->check() && auth()->user()->role === 'gerente')
        <div class="divider" style="margin: 8px 16px;"></div>
        <div class="nav-section-label">Administración</div>

        <div class="nav-item">
            <a href="{{ route('usuarios.index') }}"
               class="nav-link-custom {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Usuarios
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('proveedores.index') }}"
               class="nav-link-custom {{ request()->routeIs('proveedores.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                Proveedores
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('lotes.index') }}"
               class="nav-link-custom {{ request()->routeIs('lotes.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 10V7"/>
                </svg>
                Lotes
            </a>
        </div>
        @endif
    </nav>

    <div class="sidebar-footer">
        @auth
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;padding:0 2px">
            <span style="font-size:12px;color:var(--text-muted);flex:1">Tema</span>
            <button class="theme-toggle-app" onclick="toggleAppTheme()" title="Cambiar tema" type="button">
                <svg class="icon-app-moon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                <svg class="icon-app-sun" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </button>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Cerrar sesión
            </button>
        </form>
        @endauth
    </div>
</aside>

<!-- ── Mobile overlay ──────────────────────────────────────── -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- ── Mobile topbar ───────────────────────────────────────── -->
<header class="topbar">
    <div class="topbar-brand">
        <div class="brand-icon" style="width:30px;height:30px">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
        </div>
        <h2>MediCare</h2>
    </div>
    <button class="menu-toggle" onclick="toggleSidebar()" aria-label="Menú">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>
</header>

<!-- ── Main ────────────────────────────────────────────────── -->
<main class="main-wrapper">
    <div class="page-container">

        {{-- Alerts --}}
        @if(session('success'))
        <div class="alert-mc alert-success" role="alert">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('success') }}</span>
            <button class="close-btn" onclick="this.closest('.alert-mc').remove()" aria-label="Cerrar">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert-mc alert-error" role="alert">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('error') }}</span>
            <button class="close-btn" onclick="this.closest('.alert-mc').remove()" aria-label="Cerrar">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        @endif
        @if(session('warning'))
        <div class="alert-mc alert-warning" role="alert">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <span>{{ session('warning') }}</span>
            <button class="close-btn" onclick="this.closest('.alert-mc').remove()" aria-label="Cerrar">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        @endif
        @if(session('info'))
        <div class="alert-mc alert-info" role="alert">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('info') }}</span>
            <button class="close-btn" onclick="this.closest('.alert-mc').remove()" aria-label="Cerrar">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        @endif

        @yield('content')
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.6/dist/sweetalert2.all.min.js"></script>
<script>
// ── Theme init ──
(function(){
    const h = document.getElementById('html-root');
    const s = localStorage.getItem('mc-theme') || 'dark';
    if (s === 'light') h.classList.add('light');
})();
function toggleAppTheme() {
    const h = document.getElementById('html-root');
    h.classList.toggle('light');
    localStorage.setItem('mc-theme', h.classList.contains('light') ? 'light' : 'dark');
}
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('open');
}
// auto-dismiss alerts after 5s
document.querySelectorAll('.alert-mc').forEach(el => {
    setTimeout(() => el.style.cssText = 'opacity:0;transform:translateY(-8px);transition:all 0.3s;margin-bottom:0;padding-top:0;padding-bottom:0;height:0;overflow:hidden', 5000);
    setTimeout(() => el.remove(), 5300);
});
</script>
</body>
</html>
