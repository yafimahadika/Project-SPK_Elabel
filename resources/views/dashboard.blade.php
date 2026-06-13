<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - SPK E-Label</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --brand: #0b33ff;
            --brand-dark: #0827c7;
            --brand-soft: #e8edff;
            --ink: #101828;
            --muted: #667085;
            --line: #d7dff0;
            --page: #eef2ff;
            --paper: #ffffff;
            --soft: #f8faff;
            --danger: #ef4444;
            --sidebar: 282px;
            --sidebar-closed: 92px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background:
                radial-gradient(circle at top right, rgba(11, 51, 255, 0.1), transparent 34%),
                linear-gradient(180deg, #f7f9ff 0%, var(--page) 100%);
            color: var(--ink);
        }

        svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            fill: none;
            flex: 0 0 auto;
        }

        .app-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: var(--sidebar) 1fr;
            transition: grid-template-columns 320ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        body.sidebar-collapsed .app-shell {
            grid-template-columns: var(--sidebar-closed) 1fr;
        }

        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            background: rgba(255, 255, 255, 0.94);
            border-right: 1px solid var(--line);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            backdrop-filter: blur(14px);
            box-shadow: 12px 0 40px rgba(16, 24, 40, 0.04);
            transition: width 320ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 320ms ease;
        }

        .sidebar-head {
            height: 76px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--line);
        }

        .brand-logo {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            object-fit: contain;
            flex: 0 0 auto;
            box-shadow: 0 12px 24px rgba(11, 51, 255, 0.2);
            transition: width 300ms cubic-bezier(0.22, 1, 0.36, 1),
                height 300ms cubic-bezier(0.22, 1, 0.36, 1),
                margin 300ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        .brand-text {
            min-width: 0;
            max-width: 180px;
            overflow: hidden;
            opacity: 1;
            transform: translateX(0);
            transition: opacity 180ms ease,
                transform 220ms ease,
                max-width 280ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        .brand-text strong {
            display: block;
            color: var(--brand);
            font-size: 15px;
            line-height: 1.2;
        }

        .brand-text span {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-top: 4px;
            white-space: nowrap;
        }

        .user-card {
            margin: 18px 16px 12px;
            padding: 14px;
            border: 1px solid #cfd8ff;
            border-radius: 8px;
            background: linear-gradient(135deg, #ffffff 0%, #f3f6ff 100%);
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 16px 34px rgba(11, 51, 255, 0.08);
            transition: width 300ms cubic-bezier(0.22, 1, 0.36, 1),
                height 300ms cubic-bezier(0.22, 1, 0.36, 1),
                margin 300ms cubic-bezier(0.22, 1, 0.36, 1),
                padding 300ms cubic-bezier(0.22, 1, 0.36, 1),
                gap 220ms ease;
        }

        .avatar {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--brand), var(--brand-dark));
            color: #ffffff;
            display: grid;
            place-items: center;
            font-weight: 800;
            flex: 0 0 auto;
        }

        .user-meta {
            min-width: 0;
            max-width: 150px;
            overflow: hidden;
            opacity: 1;
            transform: translateX(0);
            transition: opacity 180ms ease,
                transform 220ms ease,
                max-width 280ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        .user-meta strong,
        .user-meta span {
            display: block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-meta strong {
            font-size: 14px;
        }

        .user-meta span {
            margin-top: 5px;
            color: var(--muted);
            font-size: 12px;
            text-transform: capitalize;
        }

        .nav-menu {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 8px 12px;
            display: grid;
            align-content: start;
            gap: 5px;
            scrollbar-width: thin;
            scrollbar-color: #b7c4ff transparent;
            transition: padding 300ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        .nav-menu::-webkit-scrollbar {
            width: 7px;
        }

        .nav-menu::-webkit-scrollbar-thumb {
            background: #b7c4ff;
            border-radius: 999px;
        }

        .nav-link {
            min-height: 44px;
            padding: 0 12px;
            border-radius: 8px;
            color: #344054;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 700;
            transition: width 300ms cubic-bezier(0.22, 1, 0.36, 1),
                min-height 300ms cubic-bezier(0.22, 1, 0.36, 1),
                padding 300ms cubic-bezier(0.22, 1, 0.36, 1),
                gap 220ms ease,
                background 160ms ease,
                color 160ms ease,
                transform 160ms ease,
                box-shadow 220ms ease;
        }

        .nav-link:hover {
            background: var(--brand-soft);
            color: var(--brand);
            transform: translateX(2px);
        }

        .nav-link.active {
            background: linear-gradient(135deg, var(--brand), var(--brand-dark));
            color: #ffffff;
            box-shadow: 0 12px 24px rgba(11, 51, 255, 0.18);
        }

        .nav-icon {
            width: 24px;
            height: 24px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            transition: transform 220ms ease;
        }

        .nav-text {
            white-space: nowrap;
            opacity: 1;
            transform: translateX(0);
            max-width: 170px;
            overflow: hidden;
            transition: opacity 180ms ease, transform 220ms ease, max-width 260ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.96);
            flex: 0 0 auto;
        }

        .logout {
            width: 100%;
            height: 44px;
            border: 0;
            border-radius: 8px;
            background: #fff1f1;
            color: #dc2626;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .logout:hover {
            background: var(--danger);
            color: #ffffff;
        }

        .main-area {
            min-width: 0;
            transition: padding 320ms ease;
        }

        .topbar {
            min-height: 76px;
            padding: 14px 28px;
            background: rgba(255, 255, 255, 0.78);
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            position: sticky;
            top: 0;
            z-index: 2;
            backdrop-filter: blur(14px);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .toggle-btn {
            width: 44px;
            height: 44px;
            border: 1px solid #cfd8ff;
            border-radius: 8px;
            background: var(--paper);
            color: var(--brand);
            cursor: pointer;
            display: grid;
            place-items: center;
            box-shadow: 0 10px 24px rgba(11, 51, 255, 0.08);
        }

        .page-title h1 {
            margin: 0;
            font-size: 24px;
            letter-spacing: 0;
        }

        .page-title p {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        .content {
            padding: 28px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }

        .stat-card,
        .panel,
        .quick-card {
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: 0 16px 38px rgba(16, 24, 40, 0.06);
        }

        .stat-card {
            min-height: 112px;
            padding: 18px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: "";
            position: absolute;
            right: -28px;
            bottom: -34px;
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background: rgba(11, 51, 255, 0.08);
        }

        .stat-card span {
            color: var(--muted);
            font-size: 13px;
        }

        .stat-card strong {
            display: block;
            margin-top: 10px;
            font-size: 30px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 8px;
            background: var(--brand-soft);
            color: var(--brand);
            display: grid;
            place-items: center;
            flex: 0 0 auto;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1.4fr 0.8fr;
            gap: 18px;
        }

        .visual-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 18px;
            margin-top: 18px;
        }

        .panel {
            padding: 24px;
        }

        .panel h2,
        .quick-card h2 {
            margin: 0 0 12px;
            font-size: 20px;
        }

        .panel p,
        .quick-card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .quick-card {
            padding: 22px;
        }

        .chart-card {
            padding: 22px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: 0 16px 38px rgba(16, 24, 40, 0.06);
        }

        .chart-card h2 {
            margin: 0 0 6px;
            font-size: 20px;
        }

        .chart-card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.6;
            font-size: 14px;
        }

        .bar-chart {
            display: grid;
            gap: 14px;
            margin-top: 22px;
        }

        .bar-row {
            display: grid;
            grid-template-columns: 92px 1fr 42px;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            font-weight: 700;
            color: #344054;
        }

        .bar-track {
            height: 12px;
            border-radius: 999px;
            background: #e7ecff;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--brand), #5b7cff);
            box-shadow: 0 8px 18px rgba(11, 51, 255, 0.22);
        }

        .bar-score {
            color: var(--brand);
            text-align: right;
        }

        .empty-state {
            margin-top: 18px;
            padding: 18px;
            border: 1px dashed #b7c4ff;
            border-radius: 8px;
            background: #f8faff;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
            text-align: center;
        }

        .donut-wrap {
            display: grid;
            grid-template-columns: 170px 1fr;
            align-items: center;
            gap: 20px;
            margin-top: 20px;
        }

        .donut-chart {
            width: 170px;
            height: 170px;
            border-radius: 50%;
            background: conic-gradient(var(--donut-gradient));
            display: grid;
            place-items: center;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.4), 0 18px 30px rgba(11, 51, 255, 0.14);
        }

        .donut-center {
            width: 104px;
            height: 104px;
            border-radius: 50%;
            background: #ffffff;
            display: grid;
            place-items: center;
            text-align: center;
            color: var(--ink);
            font-weight: 800;
        }

        .donut-center span {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
        }

        .legend-list {
            display: grid;
            gap: 10px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: #344054;
            font-size: 13px;
            font-weight: 700;
        }

        .legend-name {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--brand);
        }

        .dot-green {
            background: #22c55e;
        }

        .dot-yellow {
            background: #f59e0b;
        }

        .dot-red {
            background: #ef4444;
        }

        .flow-card {
            margin-top: 18px;
            padding: 22px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: 0 16px 38px rgba(16, 24, 40, 0.06);
        }

        .flow-card h2 {
            margin: 0 0 16px;
            font-size: 20px;
        }

        .flow-diagram {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
            align-items: stretch;
        }

        .flow-step {
            min-height: 104px;
            padding: 14px;
            border-radius: 8px;
            background: linear-gradient(180deg, #ffffff 0%, #f4f7ff 100%);
            border: 1px solid #d7dff0;
            position: relative;
        }

        .flow-step:not(:last-child)::after {
            content: "";
            position: absolute;
            top: 50%;
            right: -10px;
            width: 8px;
            height: 8px;
            border-top: 2px solid var(--brand);
            border-right: 2px solid var(--brand);
            transform: translateY(-50%) rotate(45deg);
        }

        .flow-step strong {
            display: block;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .flow-step span {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .quick-list {
            display: grid;
            gap: 10px;
            margin-top: 16px;
        }

        .quick-item {
            min-height: 42px;
            padding: 0 12px;
            border-radius: 8px;
            background: var(--soft);
            color: #344054;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .quick-item svg {
            color: var(--brand);
        }

        body.sidebar-collapsed .brand-text,
        body.sidebar-collapsed .user-meta {
            opacity: 0;
            pointer-events: none;
            transform: translateX(-8px);
            max-width: 0;
        }

        body.sidebar-collapsed .nav-text {
            opacity: 0;
            pointer-events: none;
            transform: translateX(-8px);
            max-width: 0;
            overflow: hidden;
        }

        body.sidebar-collapsed .sidebar-head,
        body.sidebar-collapsed .user-card,
        body.sidebar-collapsed .nav-link {
            justify-content: center;
        }

        body.sidebar-collapsed .sidebar-head {
            padding-left: 0;
            padding-right: 0;
            gap: 0;
            width: 100%;
        }

        body.sidebar-collapsed .brand-logo {
            width: 44px;
            height: 44px;
            margin: 0 auto;
        }

        body.sidebar-collapsed .nav-menu {
            padding-left: 0;
            padding-right: 0;
            scrollbar-width: none;
        }

        body.sidebar-collapsed .nav-menu::-webkit-scrollbar {
            width: 0;
        }

        body.sidebar-collapsed .sidebar-footer {
            padding: 12px 0 16px;
        }

        body.sidebar-collapsed .logout {
            width: 52px;
            height: 44px;
            margin: 0 auto;
            padding: 0;
        }

        body.sidebar-collapsed .logout span {
            display: none;
        }

        body.sidebar-collapsed .user-card {
            width: 58px;
            height: 76px;
            min-height: 76px;
            padding: 14px 6px;
            margin: 18px auto 12px;
            gap: 0;
        }

        body.sidebar-collapsed .nav-link {
            width: 52px;
            min-height: 44px;
            padding: 0;
            margin: 0 auto;
            gap: 0;
        }

        body.sidebar-collapsed .nav-link:hover {
            transform: none;
        }

        body.sidebar-collapsed .nav-icon {
            transform: scale(1.04);
        }

        @media (max-width: 1040px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .visual-grid {
                grid-template-columns: 1fr;
            }

            .flow-diagram {
                grid-template-columns: 1fr;
            }

            .flow-step:not(:last-child)::after {
                top: auto;
                right: 50%;
                bottom: -10px;
                transform: translateX(50%) rotate(135deg);
            }
        }

        @media (max-width: 900px) {
            .app-shell,
            body.sidebar-collapsed .app-shell {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: fixed;
                z-index: 4;
                width: 282px;
                transform: translateX(-100%);
                transition: transform 180ms ease;
            }

            body.sidebar-open .sidebar {
                transform: translateX(0);
            }

            body.sidebar-collapsed .brand-text,
            body.sidebar-collapsed .user-meta,
            body.sidebar-collapsed .nav-text,
            body.sidebar-collapsed .sidebar-footer {
                display: block;
            }

            body.sidebar-collapsed .sidebar-head,
            body.sidebar-collapsed .user-card,
            body.sidebar-collapsed .nav-link {
                justify-content: flex-start;
            }
        }

        @media (max-width: 640px) {
            .topbar {
                padding: 12px 16px;
                align-items: flex-start;
            }

            .content {
                padding: 18px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .donut-wrap {
                grid-template-columns: 1fr;
                justify-items: center;
            }

            .legend-list {
                width: 100%;
            }

            .bar-row {
                grid-template-columns: 72px 1fr 36px;
            }
        }
    </style>
    <script>
        if (localStorage.getItem('sidebar-collapsed') === 'true') {
            document.documentElement.classList.add('sidebar-collapsed-ready');
        }
    </script>
    <style>
        html.sidebar-collapsed-ready body {
            visibility: hidden;
        }
    </style>
</head>
<body>
    @php
        $user = auth()->user();
        $name = $user->name ?? 'Pengguna';
        $role = $user->role ?? 'admin';
        $initials = collect(explode(' ', trim($name)))
            ->filter()
            ->take(2)
            ->map(fn ($word) => strtoupper(substr($word, 0, 1)))
            ->implode('');
    @endphp

    <div class="app-shell">
        <aside class="sidebar" aria-label="Menu utama">
            <div class="sidebar-head">
                <img class="brand-logo" src="{{ asset('logo-elbl.svg') }}" alt="Logo E-Label">
                <div class="brand-text">
                    <strong>SPK E-Label</strong>
                    <span>Live Streaming Talent</span>
                </div>
            </div>

            <div class="user-card">
                <div class="avatar">{{ $initials ?: 'U' }}</div>
                <div class="user-meta">
                    <strong>{{ $name }}</strong>
                    <span>{{ $role }}</span>
                </div>
            </div>

            <nav class="nav-menu">
                <a class="nav-link active" href="{{ route('dashboard') }}">
                    <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10Z"/><path d="M13 21h8V11h-8v10Z"/><path d="M13 3v6h8V3h-8Z"/><path d="M3 21h8v-6H3v6Z"/></svg></span>
                    <span class="nav-text">Dashboard</span>
                </a>
                <a class="nav-link" href="{{ route('talents.index') }}">
                    <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
                    <span class="nav-text">Data Talent</span>
                </a>
                <a class="nav-link" href="{{ route('jadwal-live.index') }}">
                    <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M8 2v4"/><path d="M16 2v4"/><path d="M3 10h18"/><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/></svg></span>
                    <span class="nav-text">Jadwal Live</span>
                </a>
                <a class="nav-link" href="{{ route('penilaian.index') }}">
                    <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></span>
                    <span class="nav-text">Penilaian</span>
                </a>
                <a class="nav-link" href="{{ route('kriteria.index') }}">
                    <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"/></svg></span>
                    <span class="nav-text">Kriteria</span>
                </a>
                <a class="nav-link" href="{{ route('fuzzy.index') }}">
                    <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6"/></svg></span>
                    <span class="nav-text">Proses Fuzzy</span>
                </a>
                <a class="nav-link" href="{{ route('ranking.index') }}">
                    <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg></span>
                    <span class="nav-text">Ranking</span>
                </a>
                <a class="nav-link" href="{{ route('laporan.index') }}">
                    <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/><path d="M10 9H8"/></svg></span>
                    <span class="nav-text">Laporan</span>
                </a>
                <a class="nav-link" href="{{ route('pengguna.index') }}">
                    <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
                    <span class="nav-text">Pengguna</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout" type="submit">
                        <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="toggle-btn" type="button" id="sidebarToggle" aria-label="Buka tutup menu">
                        <svg viewBox="0 0 24 24"><path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/></svg>
                    </button>
                    <div class="page-title">
                        <h1>Dashboard</h1>
                        <p>Sistem pendukung keputusan karyawan terbaik</p>
                    </div>
                </div>

            </header>

            <main class="content">
                <section class="stats-grid">
                    <div class="stat-card">
                        <div>
                            <span>Total Talent</span>
                            <strong>{{ $stats['total_talent'] }}</strong>
                        </div>
                        <div class="stat-icon"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                    </div>
                    <div class="stat-card">
                        <div>
                            <span>Jadwal Hari Ini</span>
                            <strong>{{ $stats['today_schedules'] }}</strong>
                        </div>
                        <div class="stat-icon"><svg viewBox="0 0 24 24"><path d="M8 2v4"/><path d="M16 2v4"/><path d="M3 10h18"/><rect x="3" y="4" width="18" height="18" rx="2"/></svg></div>
                    </div>
                    <div class="stat-card">
                        <div>
                            <span>Penilaian Bulan Ini</span>
                            <strong>{{ $stats['monthly_evaluations'] }}</strong>
                        </div>
                        <div class="stat-icon"><svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div>
                    </div>
                    <div class="stat-card">
                        <div>
                            <span>Ranking Terbaik</span>
                            <strong>{{ $stats['best_ranking'] }}</strong>
                        </div>
                        <div class="stat-icon"><svg viewBox="0 0 24 24"><path d="M8 21h8"/><path d="M12 17v4"/><path d="M7 4h10v5a5 5 0 0 1-10 0V4Z"/><path d="M5 9H4a2 2 0 0 1-2-2V5h5"/><path d="M19 9h1a2 2 0 0 0 2-2V5h-5"/></svg></div>
                    </div>
                </section>

                <section class="dashboard-grid">
                    <div class="panel">
                        <h2>Selamat datang, {{ $name }}</h2>
                        <p>
                            Area ini nanti akan kita isi dengan data talent, jadwal live streaming, penilaian performa, kriteria, proses Fuzzy Inference System, hasil ranking, dan laporan.
                        </p>
                    </div>

                    <div class="quick-card">
                        <h2>Aktivitas Cepat</h2>
                        <p>Shortcut modul utama untuk pekerjaan harian.</p>
                        <div class="quick-list">
                            <a class="quick-item" href="{{ route('talents.index', ['modal' => 'create']) }}"><svg viewBox="0 0 24 24"><path d="M12 5v14"/><path d="M5 12h14"/></svg>Tambah Talent</a>
                            <a class="quick-item" href="{{ route('jadwal-live.index') }}"><svg viewBox="0 0 24 24"><path d="M8 2v4"/><path d="M16 2v4"/><rect x="3" y="4" width="18" height="18" rx="2"/></svg>Buat Jadwal Live</a>
                            <a class="quick-item" href="{{ route('penilaian.index') }}"><svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5"/></svg>Input Penilaian</a>
                        </div>
                    </div>
                </section>

                <section class="visual-grid">
                    <div class="chart-card">
                        <h2>Chart Ranking Nilai Talent</h2>
                        <p>Data ranking diambil dari tabel hasil fuzzy/ranking jika sudah tersedia.</p>
                        @if (count($rankingChart) > 0)
                            <div class="bar-chart" aria-label="Chart ranking nilai talent">
                                @foreach ($rankingChart as $item)
                                    <div class="bar-row">
                                        <span>{{ $item['name'] }}</span>
                                        <div class="bar-track"><div class="bar-fill" style="width: {{ $item['percent'] }}%"></div></div>
                                        <span class="bar-score">{{ $item['score'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state">
                                Belum ada data hasil fuzzy/ranking. Chart akan tampil otomatis setelah data penilaian diproses.
                            </div>
                        @endif
                    </div>

                    <div class="chart-card">
                        <h2>Diagram Kategori Hasil</h2>
                        <p>Komposisi kategori performa talent berdasarkan nilai akhir dari database.</p>
                        <div class="donut-wrap">
                            <div class="donut-chart" style="--donut-gradient: {{ $categoryChart['gradient'] }}" aria-label="Diagram kategori hasil">
                                <div class="donut-center">
                                    {{ $categoryChart['total'] }}
                                    <span>Total Data</span>
                                </div>
                            </div>
                            <div class="legend-list">
                                @foreach ($categoryChart['items'] as $name => $item)
                                    <div class="legend-item">
                                        <span class="legend-name"><span class="legend-dot" style="background: {{ $item['color'] }}"></span>{{ $name }}</span>
                                        <span>{{ $item['percent'] }}%</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </section>

                <section class="flow-card">
                    <h2>Diagram Alur Perhitungan Fuzzy</h2>
                    <div class="flow-diagram">
                        <div class="flow-step">
                            <strong>Data Nilai</strong>
                            <span>Nilai talent dari jadwal live dan kriteria penilaian.</span>
                        </div>
                        <div class="flow-step">
                            <strong>Fuzzifikasi</strong>
                            <span>Nilai crisp diubah ke derajat keanggotaan fuzzy.</span>
                        </div>
                        <div class="flow-step">
                            <strong>Inferensi</strong>
                            <span>Aturan fuzzy diproses untuk menentukan keputusan.</span>
                        </div>
                        <div class="flow-step">
                            <strong>Defuzzifikasi</strong>
                            <span>Hasil fuzzy diubah menjadi skor akhir.</span>
                        </div>
                        <div class="flow-step">
                            <strong>Ranking</strong>
                            <span>Talent diurutkan berdasarkan nilai akhir tertinggi.</span>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <script>
        const toggle = document.getElementById('sidebarToggle');

        if (localStorage.getItem('sidebar-collapsed') === 'true') {
            document.body.classList.add('sidebar-collapsed');
        }

        document.documentElement.classList.remove('sidebar-collapsed-ready');
        document.body.style.visibility = 'visible';

        toggle.addEventListener('click', function () {
            if (window.matchMedia('(max-width: 900px)').matches) {
                document.body.classList.toggle('sidebar-open');
                return;
            }

            document.body.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebar-collapsed', document.body.classList.contains('sidebar-collapsed') ? 'true' : 'false');
        });
    </script>
</body>
</html>
