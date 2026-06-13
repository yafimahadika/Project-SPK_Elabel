<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengguna - SPK E-Label</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root{--brand:#0b33ff;--brand-dark:#0827c7;--brand-soft:#e8edff;--ink:#101828;--muted:#667085;--line:#d7dff0;--page:#eef2ff;--paper:#fff;--danger:#ef4444;--sidebar:282px;--sidebar-closed:92px}
        *{box-sizing:border-box}body{margin:0;font-family:Arial,Helvetica,sans-serif;background:linear-gradient(180deg,#f7f9ff 0%,var(--page) 100%);color:var(--ink)}svg{width:20px;height:20px;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;fill:none;flex:0 0 auto}
        .app-shell{min-height:100vh;display:grid;grid-template-columns:var(--sidebar) 1fr;transition:grid-template-columns 320ms cubic-bezier(.22,1,.36,1)}body.sidebar-collapsed .app-shell{grid-template-columns:var(--sidebar-closed) 1fr}
        .sidebar{position:sticky;top:0;height:100vh;background:rgba(255,255,255,.94);border-right:1px solid var(--line);display:flex;flex-direction:column;overflow:hidden;backdrop-filter:blur(14px)}
        .sidebar-head{height:76px;padding:16px;display:flex;align-items:center;gap:12px;border-bottom:1px solid var(--line)}.brand-logo{width:44px;height:44px;border-radius:10px;object-fit:contain;flex:0 0 auto;box-shadow:0 12px 24px rgba(11,51,255,.2);transition:width 300ms cubic-bezier(.22,1,.36,1),height 300ms cubic-bezier(.22,1,.36,1),margin 300ms cubic-bezier(.22,1,.36,1)}
        .brand-text,.user-meta{min-width:0;max-width:180px;overflow:hidden;opacity:1;transform:translateX(0);transition:opacity 180ms ease,transform 220ms ease,max-width 280ms cubic-bezier(.22,1,.36,1)}.brand-text strong{display:block;color:var(--brand);font-size:15px}.brand-text span,.user-meta span{display:block;color:var(--muted);font-size:12px;margin-top:4px;text-transform:capitalize}
        .user-card{margin:18px 16px 12px;padding:14px;border:1px solid #cfd8ff;border-radius:8px;background:linear-gradient(135deg,#fff 0%,#f3f6ff 100%);display:flex;align-items:center;gap:12px;box-shadow:0 16px 34px rgba(11,51,255,.08);transition:width 300ms cubic-bezier(.22,1,.36,1),height 300ms cubic-bezier(.22,1,.36,1),margin 300ms cubic-bezier(.22,1,.36,1),padding 300ms cubic-bezier(.22,1,.36,1),gap 220ms ease}
        .avatar{width:46px;height:46px;border-radius:10px;background:linear-gradient(135deg,var(--brand),var(--brand-dark));color:#fff;display:grid;place-items:center;font-weight:800;flex:0 0 auto}.user-meta strong,.user-meta span{display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.user-meta strong{font-size:14px}
        .nav-menu{flex:1;min-height:0;overflow-y:auto;padding:8px 12px;display:grid;align-content:start;gap:5px;scrollbar-width:none;transition:padding 300ms cubic-bezier(.22,1,.36,1)}.nav-menu::-webkit-scrollbar{width:0;height:0}.nav-link{min-height:44px;padding:0 12px;border-radius:8px;color:#344054;text-decoration:none;display:flex;align-items:center;gap:12px;font-size:14px;font-weight:700;transition:width 300ms cubic-bezier(.22,1,.36,1),min-height 300ms cubic-bezier(.22,1,.36,1),padding 300ms cubic-bezier(.22,1,.36,1),gap 220ms ease,background 160ms ease,color 160ms ease,transform 160ms ease,box-shadow 220ms ease}.nav-link:hover{background:var(--brand-soft);color:var(--brand);transform:translateX(2px)}.nav-link.active{background:linear-gradient(135deg,var(--brand),var(--brand-dark));color:#fff;box-shadow:0 12px 24px rgba(11,51,255,.18)}.nav-icon{width:24px;height:24px;display:grid;place-items:center;flex:0 0 auto}.nav-text{white-space:nowrap;opacity:1;transform:translateX(0);max-width:170px;overflow:hidden;transition:opacity 180ms ease,transform 220ms ease,max-width 260ms cubic-bezier(.22,1,.36,1)}
        .sidebar-footer{padding:16px;border-top:1px solid var(--line);background:rgba(255,255,255,.96)}.logout{width:100%;height:44px;border:0;border-radius:8px;background:#fff1f1;color:#dc2626;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px}.logout:hover{background:var(--danger);color:#fff}
        .main-area{min-width:0}.topbar{min-height:76px;padding:14px 28px;background:rgba(255,255,255,.78);border-bottom:1px solid var(--line);display:flex;align-items:center;gap:14px;position:sticky;top:0;z-index:2;backdrop-filter:blur(14px)}.toggle-btn{width:44px;height:44px;border:1px solid #cfd8ff;border-radius:8px;background:var(--paper);color:var(--brand);cursor:pointer;display:grid;place-items:center}.page-title h1{margin:0;font-size:24px}.page-title p{margin:4px 0 0;color:var(--muted);font-size:13px}
        .content{padding:28px}.panel{background:rgba(255,255,255,.94);border:1px solid var(--line);border-radius:8px;box-shadow:0 16px 38px rgba(16,24,40,.06);padding:24px;margin-bottom:18px}.panel-head{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;margin-bottom:18px}.panel h2{margin:0;font-size:20px}.panel p{margin:8px 0 0;color:var(--muted);line-height:1.7}
        .alert,.error-list{margin-bottom:18px;padding:14px 16px;border-radius:8px;font-weight:700}.alert{border:1px solid #bbf7d0;background:#f0fdf4;color:#166534}.error-list{border:1px solid #fecaca;background:#fff1f2;color:#b91c1c;line-height:1.7}
        .primary-btn,.light-btn,.secondary-btn,.danger-btn{min-height:42px;border-radius:8px;padding:0 16px;display:inline-flex;align-items:center;justify-content:center;gap:8px;font-weight:800;text-decoration:none;cursor:pointer}.primary-btn{border:0;background:linear-gradient(135deg,var(--brand),var(--brand-dark));color:#fff}.light-btn,.secondary-btn{border:1px solid var(--line);background:#fff;color:#344054}.danger-btn{border:0;background:#dc2626;color:#fff}
        .toolbar{display:flex;align-items:center;justify-content:space-between;gap:14px;margin-bottom:16px}.search-form{display:flex;align-items:center;gap:10px;flex:1;max-width:560px}.search-form input{height:42px}
        input,select{width:100%;height:40px;border:1px solid #cfd8ff;border-radius:8px;background:#f8faff;color:var(--ink);font:inherit;outline:none;padding:0 12px}input:focus,select:focus{border-color:var(--brand);box-shadow:0 0 0 3px rgba(11,51,255,.14);background:#fff}label{display:block;margin-bottom:6px;color:#344054;font-size:13px;font-weight:800}
        .table-wrap{overflow-x:auto;border:1px solid var(--line);border-radius:8px}table{width:100%;min-width:850px;border-collapse:collapse;background:#fff}th,td{padding:14px 16px;border-bottom:1px solid #edf1ff;font-size:14px;vertical-align:middle;text-align:center}th{color:#475467;background:#f8faff;font-size:13px}.text-left{text-align:left}.badge{display:inline-flex;align-items:center;min-height:28px;border-radius:999px;padding:0 10px;background:var(--brand-soft);color:var(--brand);font-size:12px;font-weight:800;text-transform:capitalize}.badge.owner{background:#ecfdf3;color:#15803d}.action-group{display:flex;align-items:center;justify-content:center;gap:8px}.icon-btn{width:36px;height:36px;border:1px solid var(--line);border-radius:8px;background:#fff;color:#344054;cursor:pointer;display:grid;place-items:center}.icon-btn.edit{color:var(--brand);background:#eef2ff}.icon-btn.delete{color:#dc2626;background:#fff1f1}.empty-state{padding:22px;color:var(--muted);text-align:center;line-height:1.7;border:1px dashed #b7c4ff;border-radius:8px;background:#f8faff}
        .pagination-wrap{display:flex;align-items:center;justify-content:space-between;gap:14px;margin-top:16px;color:var(--muted);font-size:13px}.pagination-links{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.page-link,.page-disabled,.page-active{min-width:38px;height:38px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;padding:0 12px;font-weight:800;text-decoration:none}.page-link{border:1px solid var(--line);background:#fff;color:#344054}.page-active{background:var(--brand);color:#fff}.page-disabled{border:1px solid #edf1ff;background:#f8faff;color:#98a2b3}
        .modal-backdrop{position:fixed;inset:0;z-index:20;display:none;place-items:center;padding:20px;background:rgba(15,23,42,.42);backdrop-filter:blur(8px)}.modal-backdrop.show{display:grid}.modal-card{width:min(100%,620px);border:1px solid var(--line);border-radius:10px;background:#fff;box-shadow:0 30px 90px rgba(15,23,42,.26);overflow:hidden}.modal-head{padding:16px 20px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:14px}.modal-head h2{margin:0;font-size:20px}.close-btn{width:38px;height:38px;border:1px solid var(--line);border-radius:8px;background:#fff;color:#334155;cursor:pointer;display:grid;place-items:center}.modal-body{padding:18px 20px 20px}.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px 16px}.form-group.full{grid-column:1/-1}.field-note{margin-top:6px;color:var(--muted);font-size:12px}.modal-actions{margin-top:16px;display:flex;justify-content:flex-end;gap:10px}
        .confirm-card{width:min(100%,420px);border:1px solid var(--line);border-radius:10px;background:#fff;box-shadow:0 30px 90px rgba(15,23,42,.26);padding:24px}.confirm-icon{width:54px;height:54px;border-radius:12px;background:#fff1f1;color:#dc2626;display:grid;place-items:center;margin-bottom:16px}.confirm-card h2{margin:0 0 8px;font-size:21px}.confirm-card p{margin:0;color:var(--muted);line-height:1.6}.confirm-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:22px}
        body.sidebar-collapsed .brand-text,body.sidebar-collapsed .user-meta{opacity:0;pointer-events:none;transform:translateX(-8px);max-width:0}body.sidebar-collapsed .nav-text{opacity:0;pointer-events:none;transform:translateX(-8px);max-width:0;overflow:hidden}body.sidebar-collapsed .sidebar-head,body.sidebar-collapsed .user-card,body.sidebar-collapsed .nav-link{justify-content:center}body.sidebar-collapsed .sidebar-head,body.sidebar-collapsed .nav-menu{padding-left:0;padding-right:0}body.sidebar-collapsed .sidebar-head{gap:0;width:100%}body.sidebar-collapsed .brand-logo{width:44px;height:44px;margin:0 auto}body.sidebar-collapsed .user-card{width:58px;height:76px;min-height:76px;padding:14px 6px;margin:18px auto 12px;gap:0}body.sidebar-collapsed .nav-link{width:52px;min-height:44px;padding:0;margin:0 auto;gap:0}body.sidebar-collapsed .nav-link:hover{transform:none}body.sidebar-collapsed .sidebar-footer{padding:12px 0 16px}body.sidebar-collapsed .logout{width:52px;height:44px;margin:0 auto;padding:0;gap:0}body.sidebar-collapsed .logout span{display:none}
        @media(max-width:760px){.content{padding:18px}.panel-head,.toolbar,.search-form,.pagination-wrap{display:block;max-width:none}.search-form button,.search-form a,.primary-btn{margin-top:10px}.form-grid{grid-template-columns:1fr}.pagination-links{margin-top:12px}}
    </style>
    <script>if(localStorage.getItem('sidebar-collapsed')==='true'){document.documentElement.classList.add('sidebar-collapsed-ready')}</script>
    <style>html.sidebar-collapsed-ready body{visibility:hidden}</style>
</head>
<body>
@php
    $user = auth()->user();
    $name = $user->name ?? 'Pengguna';
    $role = $user->role ?? 'admin';
    $initials = collect(explode(' ', trim($name)))->filter()->take(2)->map(fn ($word) => strtoupper(substr($word, 0, 1)))->implode('');
@endphp
<div class="app-shell">
    <aside class="sidebar" aria-label="Menu utama">
        <div class="sidebar-head"><img class="brand-logo" src="{{ asset('logo-elbl.svg') }}" alt="Logo E-Label"><div class="brand-text"><strong>SPK E-Label</strong><span>Live Streaming Talent</span></div></div>
        <div class="user-card"><div class="avatar">{{ $initials ?: 'U' }}</div><div class="user-meta"><strong>{{ $name }}</strong><span>{{ $role }}</span></div></div>
        <nav class="nav-menu">
            <a class="nav-link" href="{{ route('dashboard') }}"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10Z"/><path d="M13 21h8V11h-8v10Z"/><path d="M13 3v6h8V3h-8Z"/><path d="M3 21h8v-6H3v6Z"/></svg></span><span class="nav-text">Dashboard</span></a>
            <a class="nav-link" href="{{ route('talents.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span><span class="nav-text">Data Talent</span></a>
            <a class="nav-link" href="{{ route('jadwal-live.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M8 2v4"/><path d="M16 2v4"/><path d="M3 10h18"/><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/></svg></span><span class="nav-text">Jadwal Live</span></a>
            <a class="nav-link" href="{{ route('penilaian.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></span><span class="nav-text">Penilaian</span></a>
            <a class="nav-link" href="{{ route('kriteria.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"/></svg></span><span class="nav-text">Kriteria</span></a>
            <a class="nav-link" href="{{ route('fuzzy.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6"/></svg></span><span class="nav-text">Proses Fuzzy</span></a>
            <a class="nav-link" href="{{ route('ranking.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg></span><span class="nav-text">Ranking</span></a>
            <a class="nav-link" href="{{ route('laporan.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/><path d="M10 9H8"/></svg></span><span class="nav-text">Laporan</span></a>
            <a class="nav-link active" href="{{ route('pengguna.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span><span class="nav-text">Pengguna</span></a>
        </nav>
        <div class="sidebar-footer"><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout" type="submit"><svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg><span>Keluar</span></button></form></div>
    </aside>
    <div class="main-area">
        <header class="topbar"><button class="toggle-btn" type="button" id="sidebarToggle" aria-label="Buka tutup menu"><svg viewBox="0 0 24 24"><path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/></svg></button><div class="page-title"><h1>Pengguna</h1><p>Kelola akun admin dan owner sistem</p></div></header>
        <main class="content">
            @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="error-list">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
            <section class="panel">
                <div class="panel-head">
                    <div>
                        <h2>Daftar Pengguna</h2>
                        <p>Akun dipakai untuk login dashboard. Role admin mengelola data, sedangkan owner melihat dashboard, ranking, dan laporan.</p>
                    </div>
                    <button class="primary-btn" type="button" id="openUserModal"><svg viewBox="0 0 24 24"><path d="M12 5v14"/><path d="M5 12h14"/></svg>Tambah Pengguna</button>
                </div>
                <div class="toolbar">
                    <form class="search-form" method="GET" action="{{ route('pengguna.index') }}">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, username, atau role">
                        <button class="primary-btn" type="submit"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>Cari</button>
                        @if($search !== '')<a class="light-btn" href="{{ route('pengguna.index') }}">Reset</a>@endif
                    </form>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th class="text-left">Nama</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $account)
                                <tr>
                                    <td class="text-left">{{ $account->name }}</td>
                                    <td>{{ $account->username }}</td>
                                    <td><span class="badge {{ $account->role === 'owner' ? 'owner' : '' }}">{{ $account->role }}</span></td>
                                    <td>{{ optional($account->created_at)->format('Y-m-d') ?: '-' }}</td>
                                    <td>
                                        <div class="action-group">
                                            <button class="icon-btn edit edit-user" type="button" title="Edit"
                                                data-id="{{ $account->id }}"
                                                data-name="{{ $account->name }}"
                                                data-username="{{ $account->username }}"
                                                data-role="{{ $account->role }}">
                                                <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"/></svg>
                                            </button>
                                            <form method="POST" action="{{ route('pengguna.destroy', $account->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="icon-btn delete delete-user" type="button" title="Hapus" data-name="{{ $account->name }}" @disabled($account->id === auth()->id())>
                                                    <svg viewBox="0 0 24 24"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5"><div class="empty-state">{{ $search !== '' ? 'Data pengguna tidak ditemukan.' : 'Belum ada data pengguna.' }}</div></td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($users->count() > 0)
                    <div class="pagination-wrap">
                        <div>Menampilkan {{ $users->firstItem() }}-{{ $users->lastItem() }} dari {{ $users->total() }} data</div>
                        <div class="pagination-links">
                            @if($users->onFirstPage())<span class="page-disabled">Prev</span>@else<a class="page-link" href="{{ $users->previousPageUrl() }}">Prev</a>@endif
                            @foreach($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                                @if($page === $users->currentPage())<span class="page-active">{{ $page }}</span>@else<a class="page-link" href="{{ $url }}">{{ $page }}</a>@endif
                            @endforeach
                            @if($users->hasMorePages())<a class="page-link" href="{{ $users->nextPageUrl() }}">Next</a>@else<span class="page-disabled">Next</span>@endif
                        </div>
                    </div>
                @endif
            </section>
        </main>
    </div>
</div>

<div class="modal-backdrop" id="userModal" aria-hidden="true">
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="userModalTitle">
        <div class="modal-head">
            <h2 id="userModalTitle">Tambah Pengguna</h2>
            <button class="close-btn" type="button" id="closeUserModal" aria-label="Tutup modal"><svg viewBox="0 0 24 24"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg></button>
        </div>
        <form method="POST" action="{{ route('pengguna.store') }}" class="modal-body" id="userForm">
            @csrf
            <input type="hidden" name="_method" id="userFormMethod" value="PUT" disabled>
            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Nama</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Nama pengguna" required>
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" value="{{ old('username') }}" placeholder="contoh: admin2" required>
                </div>
                <div class="form-group full">
                    <label for="role">Role</label>
                    <select id="role" name="role" required>
                        <option value="admin" @selected(old('role', 'admin') === 'admin')>Admin</option>
                        <option value="owner" @selected(old('role') === 'owner')>Owner</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="Minimal 6 karakter">
                    <div class="field-note" id="passwordNote">Wajib diisi untuk akun baru.</div>
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Ulangi password">
                </div>
            </div>
            <div class="modal-actions">
                <button class="secondary-btn" type="button" id="cancelUserModal">Batal</button>
                <button class="primary-btn" type="submit" id="userSubmitText">Simpan Pengguna</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-backdrop" id="deleteModal" aria-hidden="true">
    <div class="confirm-card" role="dialog" aria-modal="true">
        <div class="confirm-icon"><svg viewBox="0 0 24 24"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg></div>
        <h2>Hapus Pengguna?</h2>
        <p id="deleteModalText">Akun pengguna akan dihapus permanen.</p>
        <div class="confirm-actions">
            <button class="secondary-btn" type="button" id="cancelDeleteModal">Batal</button>
            <button class="danger-btn" type="button" id="confirmDeleteUser">Ya, Hapus</button>
        </div>
    </div>
</div>

<script>
const toggle=document.getElementById('sidebarToggle');if(localStorage.getItem('sidebar-collapsed')==='true'){document.body.classList.add('sidebar-collapsed')}document.documentElement.classList.remove('sidebar-collapsed-ready');document.body.style.visibility='visible';toggle.addEventListener('click',()=>{document.body.classList.toggle('sidebar-collapsed');localStorage.setItem('sidebar-collapsed',document.body.classList.contains('sidebar-collapsed')?'true':'false')});
const modal=document.getElementById('userModal'),form=document.getElementById('userForm'),methodInput=document.getElementById('userFormMethod'),modalTitle=document.getElementById('userModalTitle'),submitText=document.getElementById('userSubmitText'),password=document.getElementById('password'),passwordConfirmation=document.getElementById('password_confirmation'),passwordNote=document.getElementById('passwordNote'),baseUrl='{{ url('/pengguna') }}';
function showModal(){modal.classList.add('show');modal.setAttribute('aria-hidden','false');document.getElementById('name').focus()}function hideModal(){modal.classList.remove('show');modal.setAttribute('aria-hidden','true')}
function resetForm(){form.action='{{ route('pengguna.store') }}';methodInput.disabled=true;modalTitle.textContent='Tambah Pengguna';submitText.textContent='Simpan Pengguna';password.required=true;passwordConfirmation.required=true;passwordNote.textContent='Wajib diisi untuk akun baru.';form.reset();document.getElementById('role').value='admin'}
document.getElementById('openUserModal').addEventListener('click',()=>{resetForm();showModal()});document.getElementById('closeUserModal').addEventListener('click',hideModal);document.getElementById('cancelUserModal').addEventListener('click',hideModal);modal.addEventListener('click',e=>{if(e.target===modal)hideModal()});
document.querySelectorAll('.edit-user').forEach(button=>button.addEventListener('click',()=>{form.action=`${baseUrl}/${button.dataset.id}`;methodInput.disabled=false;modalTitle.textContent='Edit Pengguna';submitText.textContent='Update Pengguna';document.getElementById('name').value=button.dataset.name;document.getElementById('username').value=button.dataset.username;document.getElementById('role').value=button.dataset.role;password.value='';passwordConfirmation.value='';password.required=false;passwordConfirmation.required=false;passwordNote.textContent='Kosongkan jika password tidak diganti.';showModal()}));
const deleteModal=document.getElementById('deleteModal'),deleteText=document.getElementById('deleteModalText');let pendingDeleteForm=null;document.querySelectorAll('.delete-user').forEach(button=>button.addEventListener('click',()=>{if(button.disabled)return;pendingDeleteForm=button.closest('form');deleteText.textContent=`Akun ${button.dataset.name} akan dihapus permanen.`;deleteModal.classList.add('show');deleteModal.setAttribute('aria-hidden','false')}));document.getElementById('cancelDeleteModal').addEventListener('click',()=>{deleteModal.classList.remove('show');pendingDeleteForm=null});deleteModal.addEventListener('click',e=>{if(e.target===deleteModal){deleteModal.classList.remove('show');pendingDeleteForm=null}});document.getElementById('confirmDeleteUser').addEventListener('click',()=>{if(pendingDeleteForm)pendingDeleteForm.submit()});
@if($errors->any())
showModal();
@endif
</script>
</body>
</html>
