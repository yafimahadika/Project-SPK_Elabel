<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Talent - SPK E-Label</title>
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
            background: linear-gradient(180deg, #f7f9ff 0%, var(--page) 100%);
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
        }

        .brand-text span,
        .user-meta span {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-top: 4px;
            text-transform: capitalize;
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

        .nav-menu {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 8px 12px;
            display: grid;
            align-content: start;
            gap: 5px;
            scrollbar-width: none;
            transition: padding 300ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        .nav-menu::-webkit-scrollbar {
            width: 0;
            height: 0;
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
            gap: 14px;
            position: sticky;
            top: 0;
            z-index: 2;
            backdrop-filter: blur(14px);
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
        }

        .page-title h1 {
            margin: 0;
            font-size: 24px;
        }

        .page-title p {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        .content {
            padding: 28px;
        }

        .panel,
        .field-card {
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: 0 16px 38px rgba(16, 24, 40, 0.06);
        }

        .panel {
            padding: 24px;
            margin-bottom: 18px;
        }

        .panel-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
        }

        .panel h2,
        .field-card h3 {
            margin: 0;
            font-size: 20px;
        }

        .panel p {
            margin: 8px 0 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .alert {
            margin-bottom: 18px;
            padding: 14px 16px;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            background: #f0fdf4;
            color: #166534;
            font-weight: 700;
        }

        .error-list {
            margin-bottom: 18px;
            padding: 14px 16px;
            border: 1px solid #fecaca;
            border-radius: 8px;
            background: #fff1f2;
            color: #b91c1c;
            line-height: 1.7;
        }

        .primary-btn {
            min-height: 42px;
            border: 0;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--brand), var(--brand-dark));
            color: #ffffff;
            padding: 0 16px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 16px;
        }

        .search-form {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1;
            max-width: 520px;
        }

        .search-input {
            height: 42px;
        }

        .table-tools {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
        }

        .table-tools select {
            width: auto;
            min-width: 84px;
            height: 42px;
        }

        .light-btn {
            min-height: 42px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #ffffff;
            color: #344054;
            padding: 0 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
        }

        .table-wrap {
            overflow-x: auto;
            border: 1px solid var(--line);
            border-radius: 8px;
        }

        table {
            width: 100%;
            min-width: 860px;
            border-collapse: collapse;
            background: #ffffff;
        }

        th,
        td {
            padding: 14px 16px;
            border-bottom: 1px solid #edf1ff;
            font-size: 14px;
            vertical-align: middle;
        }

        th {
            color: #475467;
            background: #f8faff;
            font-size: 13px;
            text-align: center;
        }

        th a {
            color: inherit;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            text-decoration: none;
        }

        .sort-mark {
            color: var(--brand);
            font-size: 11px;
            line-height: 1;
        }

        td {
            text-align: center;
        }

        th.text-left,
        td.text-left {
            text-align: left;
        }

        .status {
            display: inline-flex;
            align-items: center;
            min-height: 28px;
            border-radius: 999px;
            padding: 0 10px;
            background: var(--brand-soft);
            color: var(--brand);
            font-size: 12px;
            font-weight: 800;
            text-transform: capitalize;
        }

        .action-group {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .pagination-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-top: 16px;
            color: var(--muted);
            font-size: 13px;
        }

        .pagination-links {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .page-link,
        .page-disabled,
        .page-active {
            min-width: 38px;
            height: 38px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 12px;
            font-weight: 800;
            text-decoration: none;
        }

        .page-link {
            border: 1px solid var(--line);
            background: #ffffff;
            color: #344054;
        }

        .page-active {
            background: var(--brand);
            color: #ffffff;
        }

        .page-disabled {
            border: 1px solid #edf1ff;
            background: #f8faff;
            color: #98a2b3;
        }

        .icon-btn {
            width: 36px;
            height: 36px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #ffffff;
            color: #344054;
            cursor: pointer;
            display: grid;
            place-items: center;
        }

        .icon-btn.edit {
            color: var(--brand);
            background: #eef2ff;
        }

        .icon-btn.delete {
            color: #dc2626;
            background: #fff1f1;
        }

        .empty-state,
        pre {
            border: 1px dashed #b7c4ff;
            border-radius: 8px;
            background: #f8faff;
        }

        .empty-state {
            padding: 22px;
            color: var(--muted);
            text-align: center;
            line-height: 1.7;
        }

        pre {
            margin: 14px 0 0;
            padding: 16px;
            overflow-x: auto;
            color: #1f2937;
            font-size: 13px;
            line-height: 1.6;
        }

        .modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 20;
            display: none;
            place-items: center;
            padding: 20px;
            background: rgba(15, 23, 42, 0.42);
            backdrop-filter: blur(8px);
        }

        .confirm-card {
            width: min(100%, 420px);
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 30px 90px rgba(15, 23, 42, 0.26);
            padding: 24px;
        }

        .confirm-icon {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            background: #fff1f1;
            color: #dc2626;
            display: grid;
            place-items: center;
            margin-bottom: 16px;
        }

        .confirm-card h2 {
            margin: 0 0 8px;
            font-size: 21px;
        }

        .confirm-card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.6;
        }

        .confirm-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 22px;
        }

        .danger-btn {
            min-height: 42px;
            border: 0;
            border-radius: 8px;
            background: #dc2626;
            color: #ffffff;
            padding: 0 16px;
            font-weight: 800;
            cursor: pointer;
        }

        .modal-backdrop.show {
            display: grid;
        }

        .modal-card {
            width: min(100%, 700px);
            overflow: visible;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 30px 90px rgba(15, 23, 42, 0.26);
        }

        .modal-head {
            padding: 16px 20px;
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .modal-head h2 {
            margin: 0;
            font-size: 20px;
        }

        .close-btn {
            width: 38px;
            height: 38px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #ffffff;
            color: #334155;
            cursor: pointer;
            display: grid;
            place-items: center;
        }

        .modal-body {
            padding: 18px 20px 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px 16px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #344054;
            font-size: 13px;
            font-weight: 800;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid #cfd8ff;
            border-radius: 8px;
            background: #f8faff;
            color: var(--ink);
            font: inherit;
            outline: none;
        }

        input[readonly] {
            color: var(--brand);
            font-weight: 800;
            background: #eef2ff;
        }

        input,
        select {
            height: 40px;
            padding: 0 12px;
        }

        textarea {
            min-height: 74px;
            resize: vertical;
            padding: 12px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(11, 51, 255, 0.14);
            background: #ffffff;
        }

        .modal-actions {
            margin-top: 16px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .secondary-btn {
            min-height: 42px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #ffffff;
            color: #344054;
            padding: 0 16px;
            font-weight: 800;
            cursor: pointer;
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

        body.sidebar-collapsed .sidebar-head,
        body.sidebar-collapsed .nav-menu {
            padding-left: 0;
            padding-right: 0;
        }

        body.sidebar-collapsed .sidebar-head {
            gap: 0;
            width: 100%;
        }

        body.sidebar-collapsed .brand-logo {
            width: 44px;
            height: 44px;
            margin: 0 auto;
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

        body.sidebar-collapsed .sidebar-footer {
            padding: 12px 0 16px;
        }

        body.sidebar-collapsed .logout {
            width: 52px;
            height: 44px;
            margin: 0 auto;
            padding: 0;
            gap: 0;
        }

        body.sidebar-collapsed .logout span {
            display: none;
        }

        @media (max-width: 1040px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .content {
                padding: 18px;
            }

            .panel-head {
                display: block;
            }

            .primary-btn {
                margin-top: 14px;
            }

            .toolbar,
            .search-form {
                display: block;
                max-width: none;
            }

            .search-form button,
            .search-form a {
                margin-top: 10px;
            }

            .table-tools {
                margin-top: 10px;
            }

            .pagination-wrap {
                display: block;
            }

            .pagination-links {
                margin-top: 12px;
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

        $value = function ($row, array $candidates, $default = '-') use ($columns) {
            foreach ($candidates as $column) {
                if (in_array($column, $columns, true) && isset($row->{$column})) {
                    return $row->{$column};
                }
            }

            return $default;
        };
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
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10Z"/><path d="M13 21h8V11h-8v10Z"/><path d="M13 3v6h8V3h-8Z"/><path d="M3 21h8v-6H3v6Z"/></svg></span>
                    <span class="nav-text">Dashboard</span>
                </a>
                <a class="nav-link active" href="{{ route('talents.index') }}">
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
                <button class="toggle-btn" type="button" id="sidebarToggle" aria-label="Buka tutup menu">
                    <svg viewBox="0 0 24 24"><path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/></svg>
                </button>
                <div class="page-title">
                    <h1>Data Talent</h1>
                    <p>Master data talent live streaming E-Label</p>
                </div>
            </header>

            <main class="content">
                @if (session('success'))
                    <div class="alert">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="error-list">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <section class="panel">
                    <div class="panel-head">
                        <div>
                            <h2>Daftar Talent</h2>
                            <p>Kelola data talent/host live streaming yang akan dijadwalkan dan dinilai.</p>
                        </div>
                        <button class="primary-btn" type="button" id="openTalentModal">
                            <svg viewBox="0 0 24 24"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                            Tambah Talent
                        </button>
                    </div>

                    <div class="toolbar">
                        <form class="search-form" method="GET" action="{{ route('talents.index') }}">
                            <input type="hidden" name="sort" value="{{ $sort }}">
                            <input type="hidden" name="direction" value="{{ $direction }}">
                            <input type="hidden" name="per_page" value="{{ $perPage }}">
                            <input class="search-input" type="text" name="search" value="{{ $search }}" placeholder="Cari kode, nama, no HP, atau status">
                            <button class="primary-btn" type="submit">
                                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                                Cari
                            </button>
                            @if ($search !== '')
                                <a class="light-btn" href="{{ route('talents.index') }}">Reset</a>
                            @endif
                        </form>
                        <form class="table-tools" method="GET" action="{{ route('talents.index') }}">
                            <input type="hidden" name="search" value="{{ $search }}">
                            <input type="hidden" name="sort" value="{{ $sort }}">
                            <input type="hidden" name="direction" value="{{ $direction }}">
                            <span>Tampilkan</span>
                            <select name="per_page" onchange="this.form.submit()">
                                @foreach ($allowedPerPage as $option)
                                    <option value="{{ $option }}" @selected($perPage === $option)>{{ $option }}</option>
                                @endforeach
                            </select>
                            <span>data</span>
                        </form>
                    </div>

                    <div class="table-wrap">
                        @php
                            $sortUrl = function (string $column) use ($search, $perPage, $sort, $direction) {
                                $nextDirection = $sort === $column && $direction === 'asc' ? 'desc' : 'asc';

                                return route('talents.index', [
                                    'search' => $search,
                                    'per_page' => $perPage,
                                    'sort' => $column,
                                    'direction' => $nextDirection,
                                ]);
                            };

                            $sortMark = function (string $column) use ($sort, $direction) {
                                if ($sort !== $column) {
                                    return '↕';
                                }

                                return $direction === 'asc' ? '↑' : '↓';
                            };
                        @endphp
                        <table>
                            <thead>
                                <tr>
                                    <th><a href="{{ $sortUrl('kode_talent') }}">Kode <span class="sort-mark">{{ $sortMark('kode_talent') }}</span></a></th>
                                    <th class="text-left"><a href="{{ $sortUrl('nama_talent') }}">Nama Talent <span class="sort-mark">{{ $sortMark('nama_talent') }}</span></a></th>
                                    <th><a href="{{ $sortUrl('jenis_kelamin') }}">Jenis Kelamin <span class="sort-mark">{{ $sortMark('jenis_kelamin') }}</span></a></th>
                                    <th><a href="{{ $sortUrl('tanggal_join') }}">Tanggal Join <span class="sort-mark">{{ $sortMark('tanggal_join') }}</span></a></th>
                                    <th><a href="{{ $sortUrl('no_hp') }}">No. HP <span class="sort-mark">{{ $sortMark('no_hp') }}</span></a></th>
                                    <th><a href="{{ $sortUrl('status') }}">Status <span class="sort-mark">{{ $sortMark('status') }}</span></a></th>
                                    <th class="text-left"><a href="{{ $sortUrl('keterangan') }}">Keterangan <span class="sort-mark">{{ $sortMark('keterangan') }}</span></a></th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($tableExists && $talents->count() > 0)
                                    @foreach ($talents as $talent)
                                        <tr>
                                            <td>{{ $value($talent, ['kode_talent', 'code', 'kode'], '-') }}</td>
                                            <td class="text-left">{{ $value($talent, ['nama_talent', 'name', 'nama'], '-') }}</td>
                                            <td>{{ $value($talent, ['jenis_kelamin', 'gender'], '-') }}</td>
                                            <td>{{ $value($talent, ['tanggal_join', 'join_date'], '-') }}</td>
                                            <td>{{ $value($talent, ['no_hp', 'phone', 'telepon'], '-') }}</td>
                                            <td><span class="status">{{ $value($talent, ['status'], 'aktif') }}</span></td>
                                            <td class="text-left">{{ $value($talent, ['keterangan', 'notes', 'catatan'], '-') }}</td>
                                            <td>
                                                <div class="action-group">
                                                    <button
                                                        class="icon-btn edit edit-talent"
                                                        type="button"
                                                        title="Edit"
                                                        data-id="{{ $talent->id }}"
                                                        data-kode="{{ $value($talent, ['kode_talent'], '') }}"
                                                        data-nama="{{ $value($talent, ['nama_talent'], '') }}"
                                                        data-jenis-kelamin="{{ $value($talent, ['jenis_kelamin'], '') }}"
                                                        data-tanggal-join="{{ $value($talent, ['tanggal_join'], '') }}"
                                                        data-no-hp="{{ $value($talent, ['no_hp'], '') }}"
                                                        data-status="{{ $value($talent, ['status'], 'aktif') }}"
                                                        data-keterangan="{{ $value($talent, ['keterangan'], '') }}"
                                                    >
                                                        <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"/></svg>
                                                    </button>
                                                    <form method="POST" action="{{ route('talents.destroy', $talent->id) }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="icon-btn delete delete-talent" type="button" title="Hapus" data-name="{{ $value($talent, ['nama_talent'], 'talent ini') }}">
                                                            <svg viewBox="0 0 24 24"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="8">
                                            <div class="empty-state">
                                                @if ($search !== '')
                                                    Data talent dengan kata kunci <strong>{{ $search }}</strong> tidak ditemukan.
                                                @else
                                                    Belum ada data talent. Klik tombol <strong>Tambah Talent</strong> untuk menambahkan data pertama.
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    @if ($tableExists && $talents->count() > 0)
                        <div class="pagination-wrap">
                            <div>
                                Menampilkan {{ $talents->firstItem() }}-{{ $talents->lastItem() }} dari {{ $talents->total() }} data
                            </div>
                            <div class="pagination-links">
                                @if ($talents->onFirstPage())
                                    <span class="page-disabled">Prev</span>
                                @else
                                    <a class="page-link" href="{{ $talents->previousPageUrl() }}">Prev</a>
                                @endif

                                @foreach ($talents->getUrlRange(1, $talents->lastPage()) as $page => $url)
                                    @if ($page === $talents->currentPage())
                                        <span class="page-active">{{ $page }}</span>
                                    @else
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    @endif
                                @endforeach

                                @if ($talents->hasMorePages())
                                    <a class="page-link" href="{{ $talents->nextPageUrl() }}">Next</a>
                                @else
                                    <span class="page-disabled">Next</span>
                                @endif
                            </div>
                        </div>
                    @endif
                </section>
            </main>
        </div>
    </div>

    <div class="modal-backdrop" id="talentModal" aria-hidden="true">
        <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="talentModalTitle">
            <div class="modal-head">
                <h2 id="talentModalTitle">Tambah Talent</h2>
                <button class="close-btn" type="button" id="closeTalentModal" aria-label="Tutup modal">
                    <svg viewBox="0 0 24 24"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('talents.store') }}" class="modal-body" id="talentForm">
                @csrf
                <input type="hidden" name="_method" id="talentFormMethod" value="PUT" disabled>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="kode_talent">Kode Talent</label>
                        <input id="kode_talent" type="text" value="{{ $nextCode }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="nama_talent">Nama Talent</label>
                        <input id="nama_talent" name="nama_talent" type="text" value="{{ old('nama_talent') }}" placeholder="Nama lengkap talent" required>
                    </div>
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin">
                            <option value="">Pilih jenis kelamin</option>
                            <option value="Laki-laki" @selected(old('jenis_kelamin') === 'Laki-laki')>Laki-laki</option>
                            <option value="Perempuan" @selected(old('jenis_kelamin') === 'Perempuan')>Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tanggal_join">Tanggal Join E-Label</label>
                        <input id="tanggal_join" name="tanggal_join" type="date" value="{{ old('tanggal_join') }}">
                    </div>
                    <div class="form-group">
                        <label for="no_hp">No. HP</label>
                        <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif</option>
                            <option value="tidak aktif" @selected(old('status') === 'tidak aktif')>Tidak aktif</option>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label for="keterangan">Keterangan</label>
                        <textarea id="keterangan" name="keterangan" placeholder="Catatan tambahan talent">{{ old('keterangan') }}</textarea>
                    </div>
                </div>
                <div class="modal-actions">
                    <button class="secondary-btn" type="button" id="cancelTalentModal">Batal</button>
                    <button class="primary-btn" type="submit" id="talentSubmitText">Simpan Talent</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-backdrop" id="deleteModal" aria-hidden="true">
        <div class="confirm-card" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
            <div class="confirm-icon">
                <svg viewBox="0 0 24 24"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
            </div>
            <h2 id="deleteModalTitle">Hapus Data Talent?</h2>
            <p id="deleteModalText">Data yang dihapus tidak bisa dikembalikan.</p>
            <div class="confirm-actions">
                <button class="secondary-btn" type="button" id="cancelDeleteModal">Batal</button>
                <button class="danger-btn" type="button" id="confirmDeleteTalent">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <script>
        const toggle = document.getElementById('sidebarToggle');
        const modal = document.getElementById('talentModal');
        const openModal = document.getElementById('openTalentModal');
        const closeModal = document.getElementById('closeTalentModal');
        const cancelModal = document.getElementById('cancelTalentModal');
        const deleteModal = document.getElementById('deleteModal');
        const deleteText = document.getElementById('deleteModalText');
        const cancelDeleteModal = document.getElementById('cancelDeleteModal');
        const confirmDeleteTalent = document.getElementById('confirmDeleteTalent');
        const form = document.getElementById('talentForm');
        const methodInput = document.getElementById('talentFormMethod');
        const modalTitle = document.getElementById('talentModalTitle');
        const submitText = document.getElementById('talentSubmitText');
        const baseTalentUrl = '{{ url('/talents') }}';
        let pendingDeleteForm = null;

        if (localStorage.getItem('sidebar-collapsed') === 'true') {
            document.body.classList.add('sidebar-collapsed');
        }

        document.documentElement.classList.remove('sidebar-collapsed-ready');
        document.body.style.visibility = 'visible';

        toggle.addEventListener('click', function () {
            document.body.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebar-collapsed', document.body.classList.contains('sidebar-collapsed') ? 'true' : 'false');
        });

        function showModal() {
            modal.classList.add('show');
            modal.setAttribute('aria-hidden', 'false');
            document.getElementById('kode_talent').focus();
        }

        function hideModal() {
            modal.classList.remove('show');
            modal.setAttribute('aria-hidden', 'true');
        }

        function resetTalentForm() {
            form.action = '{{ route('talents.store') }}';
            methodInput.disabled = true;
            modalTitle.textContent = 'Tambah Talent';
            submitText.textContent = 'Simpan Talent';
            form.reset();
            document.getElementById('kode_talent').value = '{{ $nextCode }}';
            document.getElementById('status').value = 'aktif';
        }

        openModal.addEventListener('click', function () {
            resetTalentForm();
            showModal();
        });

        document.querySelectorAll('.edit-talent').forEach(function (button) {
            button.addEventListener('click', function () {
                form.action = `${baseTalentUrl}/${button.dataset.id}`;
                methodInput.disabled = false;
                modalTitle.textContent = 'Edit Talent';
                submitText.textContent = 'Update Talent';

                document.getElementById('kode_talent').value = button.dataset.kode;
                document.getElementById('nama_talent').value = button.dataset.nama;
                document.getElementById('jenis_kelamin').value = button.dataset.jenisKelamin;
                document.getElementById('tanggal_join').value = button.dataset.tanggalJoin;
                document.getElementById('no_hp').value = button.dataset.noHp;
                document.getElementById('status').value = button.dataset.status;
                document.getElementById('keterangan').value = button.dataset.keterangan;

                showModal();
            });
        });
        closeModal.addEventListener('click', hideModal);
        cancelModal.addEventListener('click', hideModal);

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                hideModal();
            }
        });

        document.querySelectorAll('.delete-talent').forEach(function (button) {
            button.addEventListener('click', function () {
                pendingDeleteForm = button.closest('form');
                deleteText.textContent = `Data ${button.dataset.name} akan dihapus permanen.`;
                deleteModal.classList.add('show');
                deleteModal.setAttribute('aria-hidden', 'false');
            });
        });

        function hideDeleteModal() {
            deleteModal.classList.remove('show');
            deleteModal.setAttribute('aria-hidden', 'true');
            pendingDeleteForm = null;
        }

        cancelDeleteModal.addEventListener('click', hideDeleteModal);

        deleteModal.addEventListener('click', function (event) {
            if (event.target === deleteModal) {
                hideDeleteModal();
            }
        });

        confirmDeleteTalent.addEventListener('click', function () {
            if (pendingDeleteForm) {
                pendingDeleteForm.submit();
            }
        });

        @if ($errors->any())
            showModal();
        @endif
    </script>
</body>
</html>
