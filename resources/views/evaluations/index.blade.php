<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Penilaian - SPK E-Label</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root{--brand:#0b33ff;--brand-dark:#0827c7;--brand-soft:#e8edff;--ink:#101828;--muted:#667085;--line:#d7dff0;--page:#eef2ff;--paper:#fff;--danger:#ef4444;--sidebar:282px;--sidebar-closed:92px}
        *{box-sizing:border-box}body{margin:0;font-family:Arial,Helvetica,sans-serif;background:linear-gradient(180deg,#f7f9ff 0%,var(--page) 100%);color:var(--ink)}svg{width:20px;height:20px;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;fill:none;flex:0 0 auto}
        .app-shell{min-height:100vh;display:grid;grid-template-columns:var(--sidebar) 1fr;transition:grid-template-columns 320ms cubic-bezier(.22,1,.36,1)}body.sidebar-collapsed .app-shell{grid-template-columns:var(--sidebar-closed) 1fr}.sidebar{position:sticky;top:0;height:100vh;background:rgba(255,255,255,.94);border-right:1px solid var(--line);display:flex;flex-direction:column;overflow:hidden;backdrop-filter:blur(14px)}.sidebar-head{height:76px;padding:16px;display:flex;align-items:center;gap:12px;border-bottom:1px solid var(--line)}.brand-logo{width:44px;height:44px;border-radius:10px;object-fit:contain;flex:0 0 auto;box-shadow:0 12px 24px rgba(11,51,255,.2);transition:width 300ms cubic-bezier(.22,1,.36,1),height 300ms cubic-bezier(.22,1,.36,1),margin 300ms cubic-bezier(.22,1,.36,1)}.brand-text,.user-meta{min-width:0;max-width:180px;overflow:hidden;opacity:1;transform:translateX(0);transition:opacity 180ms ease,transform 220ms ease,max-width 280ms cubic-bezier(.22,1,.36,1)}.brand-text strong{display:block;color:var(--brand);font-size:15px}.brand-text span,.user-meta span{display:block;color:var(--muted);font-size:12px;margin-top:4px;text-transform:capitalize}.user-card{margin:18px 16px 12px;padding:14px;border:1px solid #cfd8ff;border-radius:8px;background:linear-gradient(135deg,#fff 0%,#f3f6ff 100%);display:flex;align-items:center;gap:12px;box-shadow:0 16px 34px rgba(11,51,255,.08);transition:width 300ms cubic-bezier(.22,1,.36,1),height 300ms cubic-bezier(.22,1,.36,1),margin 300ms cubic-bezier(.22,1,.36,1),padding 300ms cubic-bezier(.22,1,.36,1),gap 220ms ease}.avatar{width:46px;height:46px;border-radius:10px;background:linear-gradient(135deg,var(--brand),var(--brand-dark));color:#fff;display:grid;place-items:center;font-weight:800;flex:0 0 auto}.user-meta strong,.user-meta span{display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.user-meta strong{font-size:14px}.nav-menu{flex:1;min-height:0;overflow-y:auto;padding:8px 12px;display:grid;align-content:start;gap:5px;scrollbar-width:none;transition:padding 300ms cubic-bezier(.22,1,.36,1)}.nav-menu::-webkit-scrollbar{width:0;height:0}.nav-link{min-height:44px;padding:0 12px;border-radius:8px;color:#344054;text-decoration:none;display:flex;align-items:center;gap:12px;font-size:14px;font-weight:700;transition:width 300ms cubic-bezier(.22,1,.36,1),min-height 300ms cubic-bezier(.22,1,.36,1),padding 300ms cubic-bezier(.22,1,.36,1),gap 220ms ease,background 160ms ease,color 160ms ease,transform 160ms ease,box-shadow 220ms ease}.nav-link:hover{background:var(--brand-soft);color:var(--brand);transform:translateX(2px)}.nav-link.active{background:linear-gradient(135deg,var(--brand),var(--brand-dark));color:#fff;box-shadow:0 12px 24px rgba(11,51,255,.18)}.nav-icon{width:24px;height:24px;display:grid;place-items:center;flex:0 0 auto;transition:transform 220ms ease}.nav-text{white-space:nowrap;opacity:1;transform:translateX(0);max-width:170px;overflow:hidden;transition:opacity 180ms ease,transform 220ms ease,max-width 260ms cubic-bezier(.22,1,.36,1)}.sidebar-footer{padding:16px;border-top:1px solid var(--line);background:rgba(255,255,255,.96)}.logout{width:100%;height:44px;border:0;border-radius:8px;background:#fff1f1;color:#dc2626;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px}.logout:hover{background:var(--danger);color:#fff}
        .main-area{min-width:0}.topbar{min-height:76px;padding:14px 28px;background:rgba(255,255,255,.78);border-bottom:1px solid var(--line);display:flex;align-items:center;gap:14px;position:sticky;top:0;z-index:2;backdrop-filter:blur(14px)}.toggle-btn{width:44px;height:44px;border:1px solid #cfd8ff;border-radius:8px;background:var(--paper);color:var(--brand);cursor:pointer;display:grid;place-items:center}.page-title h1{margin:0;font-size:24px}.page-title p{margin:4px 0 0;color:var(--muted);font-size:13px}.content{padding:28px}.panel{background:rgba(255,255,255,.94);border:1px solid var(--line);border-radius:8px;box-shadow:0 16px 38px rgba(16,24,40,.06);padding:24px;margin-bottom:18px}.panel-head{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;margin-bottom:18px}.panel h2{margin:0;font-size:20px}.panel p{margin:8px 0 0;color:var(--muted);line-height:1.7}.alert,.error-list{margin-bottom:18px;padding:14px 16px;border-radius:8px;font-weight:700}.alert{border:1px solid #bbf7d0;background:#f0fdf4;color:#166534}.error-list{border:1px solid #fecaca;background:#fff1f2;color:#b91c1c;line-height:1.7}.primary-btn,.light-btn,.secondary-btn,.danger-btn{height:42px;min-height:42px;border-radius:8px;padding:0 16px;display:inline-flex;align-items:center;justify-content:center;gap:8px;font-weight:800;text-decoration:none;cursor:pointer;white-space:nowrap}.primary-btn{border:0;background:linear-gradient(135deg,var(--brand),var(--brand-dark));color:#fff}.light-btn,.secondary-btn{border:1px solid var(--line);background:#fff;color:#344054}.danger-btn{border:0;background:#dc2626;color:#fff}.danger-btn:disabled{cursor:not-allowed;opacity:.48}input{width:100%;height:40px;border:1px solid #cfd8ff;border-radius:8px;background:#f8faff;color:var(--ink);font:inherit;outline:none;padding:0 12px}.stats-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}.stat{border:1px solid var(--line);border-radius:8px;background:#f8faff;padding:16px}.stat span{display:block;color:var(--muted);font-size:12px;font-weight:800}.stat strong{display:block;margin-top:8px;font-size:24px}.toolbar{display:flex;align-items:center;justify-content:space-between;gap:14px;margin-bottom:16px}.search-form{display:flex;align-items:center;gap:10px;flex:1}.search-form input[type=text]{max-width:320px}.search-form input[type=date]{max-width:160px}.table-wrap{overflow-x:auto;border:1px solid var(--line);border-radius:8px}table{width:100%;min-width:1160px;border-collapse:collapse;background:#fff}th,td{padding:14px 16px;border-bottom:1px solid #edf1ff;font-size:14px;vertical-align:middle;text-align:center}th{color:#475467;background:#f8faff;font-size:13px}.select-col{width:48px;padding-left:18px;padding-right:10px}.row-check,.select-all-check{width:18px;height:18px;margin:0;padding:0;accent-color:var(--brand);cursor:pointer}.text-left{text-align:left}.score{display:inline-flex;min-width:58px;height:30px;border-radius:999px;align-items:center;justify-content:center;background:var(--brand-soft);color:var(--brand);font-weight:800}.category{font-weight:800}.empty-state{padding:22px;color:var(--muted);text-align:center;line-height:1.7;border:1px dashed #b7c4ff;border-radius:8px;background:#f8faff}.pagination-wrap{display:flex;align-items:center;justify-content:space-between;gap:14px;margin-top:16px;color:var(--muted);font-size:13px}.pagination-links{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.page-link,.page-disabled,.page-active{min-width:38px;height:38px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;padding:0 12px;font-weight:800;text-decoration:none}.page-link{border:1px solid var(--line);background:#fff;color:#344054}.page-active{background:var(--brand);color:#fff}.page-disabled{border:1px solid #edf1ff;background:#f8faff;color:#98a2b3}.modal-backdrop{position:fixed;inset:0;z-index:20;display:none;place-items:center;padding:12px;background:rgba(15,23,42,.42);backdrop-filter:blur(8px)}.modal-backdrop.show{display:grid}.modal-card{width:min(100%,520px);max-height:calc(100vh - 24px);overflow:hidden;border:1px solid var(--line);border-radius:10px;background:#fff;box-shadow:0 30px 90px rgba(15,23,42,.26)}.modal-head{padding:14px 18px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:14px}.modal-head h2{margin:0;font-size:20px}.close-btn{width:34px;height:34px;border:1px solid var(--line);border-radius:8px;background:#fff;color:#334155;cursor:pointer;display:grid;place-items:center}.modal-body{padding:18px}.upload-box{border:1px dashed #b7c4ff;border-radius:8px;background:#f8faff;padding:18px}.upload-box input[type=file]{height:auto;padding:10px 12px;background:#fff}.modal-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:18px}
        body.sidebar-collapsed .brand-text,body.sidebar-collapsed .user-meta{opacity:0;pointer-events:none;transform:translateX(-8px);max-width:0}body.sidebar-collapsed .nav-text{opacity:0;pointer-events:none;transform:translateX(-8px);max-width:0;overflow:hidden}body.sidebar-collapsed .sidebar-head,body.sidebar-collapsed .user-card,body.sidebar-collapsed .nav-link{justify-content:center}body.sidebar-collapsed .sidebar-head,body.sidebar-collapsed .nav-menu{padding-left:0;padding-right:0}body.sidebar-collapsed .sidebar-head{gap:0;width:100%}body.sidebar-collapsed .brand-logo{width:44px;height:44px;margin:0 auto}body.sidebar-collapsed .user-card{width:58px;height:76px;min-height:76px;padding:14px 6px;margin:18px auto 12px;gap:0}body.sidebar-collapsed .nav-link{width:52px;min-height:44px;padding:0;margin:0 auto;gap:0}body.sidebar-collapsed .nav-link:hover{transform:none}body.sidebar-collapsed .nav-icon{transform:scale(1.04)}body.sidebar-collapsed .sidebar-footer{padding:12px 0 16px}body.sidebar-collapsed .logout{width:52px;height:44px;margin:0 auto;padding:0;gap:0}body.sidebar-collapsed .logout span{display:none}
        @media(max-width:980px){.stats-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.panel-head,.toolbar,.search-form{display:block}.upload-form,.search-form{margin-top:12px}.primary-btn,.light-btn{margin-top:10px}}@media(max-width:640px){.content{padding:18px}.stats-grid{grid-template-columns:1fr}}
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
    $rupiah = fn ($value) => 'Rp' . number_format((int) $value, 0, ',', '.');
    $duration = fn ($seconds) => floor($seconds / 3600) . 'j ' . floor(($seconds % 3600) / 60) . 'm';
@endphp
<div class="app-shell">
    <aside class="sidebar" aria-label="Menu utama">
        <div class="sidebar-head"><img class="brand-logo" src="{{ asset('logo-elbl.svg') }}" alt="Logo E-Label"><div class="brand-text"><strong>SPK E-Label</strong><span>Live Streaming Talent</span></div></div>
        <div class="user-card"><div class="avatar">{{ $initials ?: 'U' }}</div><div class="user-meta"><strong>{{ $name }}</strong><span>{{ $role }}</span></div></div>
        <nav class="nav-menu">
            <a class="nav-link" href="{{ route('dashboard') }}"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10Z"/><path d="M13 21h8V11h-8v10Z"/><path d="M13 3v6h8V3h-8Z"/><path d="M3 21h8v-6H3v6Z"/></svg></span><span class="nav-text">Dashboard</span></a>
            <a class="nav-link" href="{{ route('talents.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span><span class="nav-text">Data Talent</span></a>
            <a class="nav-link" href="{{ route('jadwal-live.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M8 2v4"/><path d="M16 2v4"/><path d="M3 10h18"/><rect x="3" y="4" width="18" height="18" rx="2"/></svg></span><span class="nav-text">Jadwal Live</span></a>
            <a class="nav-link active" href="{{ route('penilaian.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5"/></svg></span><span class="nav-text">Penilaian</span></a>
            <a class="nav-link" href="{{ route('kriteria.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"/></svg></span><span class="nav-text">Kriteria</span></a>
            <a class="nav-link" href="{{ route('fuzzy.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6"/></svg></span><span class="nav-text">Proses Fuzzy</span></a>
            <a class="nav-link" href="{{ route('ranking.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg></span><span class="nav-text">Ranking</span></a>
            <a class="nav-link" href="{{ route('laporan.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/><path d="M10 9H8"/></svg></span><span class="nav-text">Laporan</span></a>
            <a class="nav-link" href="{{ route('pengguna.index') }}"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span><span class="nav-text">Pengguna</span></a>
        </nav>
        <div class="sidebar-footer"><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout" type="submit"><svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg><span>Keluar</span></button></form></div>
    </aside>
    <div class="main-area">
        <header class="topbar"><button class="toggle-btn" type="button" id="sidebarToggle" aria-label="Buka tutup menu"><svg viewBox="0 0 24 24"><path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/></svg></button><div class="page-title"><h1>Penilaian</h1><p>Upload Excel TikTok Studio hasil live untuk membuat nilai performa.</p></div></header>
        <main class="content">
            @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="error-list">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
            <section class="panel">
                <div class="panel-head"><div><h2>Upload Data TikTok Studio</h2></div></div>
                <div class="stats-grid">
                    <div class="stat"><span>Total Data</span><strong>{{ number_format($stats['total'], 0, ',', '.') }}</strong></div>
                    <div class="stat"><span>Total GMV</span><strong>{{ $rupiah($stats['gmv']) }}</strong></div>
                    <div class="stat"><span>Rata-rata Nilai</span><strong>{{ number_format($stats['avg_score'], 2, ',', '.') }}</strong></div>
                    <div class="stat"><span>Talent Terbaik</span><strong>{{ $stats['best'] }}</strong></div>
                </div>
            </section>
            <section class="panel">
                <div class="panel-head"><div><h2>Data Penilaian</h2></div></div>
                <div class="toolbar"><form class="search-form" method="GET" action="{{ route('penilaian.index') }}"><input type="text" name="search" value="{{ $search }}" placeholder="Cari live atau talent"><input type="date" name="date_from" value="{{ $dateFrom }}"><input type="date" name="date_to" value="{{ $dateTo }}"><button class="primary-btn" type="submit"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>Cari</button><button class="primary-btn" type="button" id="openUploadModal"><svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m17 8-5-5-5 5"/><path d="M12 3v12"/></svg>Upload Excel</button><button class="danger-btn" type="button" id="bulkDeleteButton" disabled><svg viewBox="0 0 24 24"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>Hapus</button>@if($search !== '' || $dateFrom !== '' || $dateTo !== '')<a class="light-btn" href="{{ route('penilaian.index') }}">Reset</a>@endif</form></div>
                <form id="bulkDeleteForm" method="POST" action="{{ route('penilaian.bulk-destroy') }}">@csrf @method('DELETE')</form>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th class="select-col"><input class="select-all-check" type="checkbox" id="selectAllEvaluations" aria-label="Pilih semua data penilaian"></th><th>Tanggal</th><th>Talent</th><th>Jumlah Live</th><th>Durasi Total</th><th>GMV Total</th><th>Item</th><th>Orders</th><th>Views</th><th>Clicks</th><th>Likes</th><th>Komentar</th><th>Share</th><th>Nilai</th><th>Kategori</th></tr></thead>
                        <tbody>
                            @forelse($evaluations as $item)
                                <tr>
                                    <td class="select-col"><input class="row-check" type="checkbox" name="groups[]" value="{{ $item->live_date }}|{{ $item->talent_name ?: '-' }}" form="bulkDeleteForm" aria-label="Pilih penilaian {{ $item->live_date }}"></td>
                                    <td>{{ \Carbon\Carbon::parse($item->live_date)->format('Y-m-d') }}</td>
                                    <td>{{ $item->talent_name ?: '-' }}</td>
                                    <td>{{ number_format($item->live_count, 0, ',', '.') }}</td>
                                    <td>{{ $duration($item->duration_seconds) }}</td>
                                    <td>{{ $rupiah($item->attributed_gmv) }}</td>
                                    <td>{{ number_format($item->attributed_items_sold, 0, ',', '.') }}</td>
                                    <td>{{ number_format($item->attributed_orders, 0, ',', '.') }}</td>
                                    <td>{{ number_format($item->views, 0, ',', '.') }}</td>
                                    <td>{{ number_format($item->product_clicks, 0, ',', '.') }}</td>
                                    <td>{{ number_format($item->likes, 0, ',', '.') }}</td>
                                    <td>{{ number_format($item->comments, 0, ',', '.') }}</td>
                                    <td>{{ number_format($item->shares, 0, ',', '.') }}</td>
                                    <td><span class="score">{{ number_format($item->score, 2, ',', '.') }}</span></td>
                                    <td class="category">{{ $item->category }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="15"><div class="empty-state">Belum ada data penilaian. Upload file Excel dari TikTok Studio untuk mulai mengisi data.</div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($evaluations->count() > 0)<div class="pagination-wrap"><div>Menampilkan {{ $evaluations->firstItem() }}-{{ $evaluations->lastItem() }} dari {{ $evaluations->total() }} data</div><div class="pagination-links">@if($evaluations->onFirstPage())<span class="page-disabled">Prev</span>@else<a class="page-link" href="{{ $evaluations->previousPageUrl() }}">Prev</a>@endif @foreach($evaluations->getUrlRange(1,$evaluations->lastPage()) as $page=>$url)@if($page===$evaluations->currentPage())<span class="page-active">{{ $page }}</span>@else<a class="page-link" href="{{ $url }}">{{ $page }}</a>@endif @endforeach @if($evaluations->hasMorePages())<a class="page-link" href="{{ $evaluations->nextPageUrl() }}">Next</a>@else<span class="page-disabled">Next</span>@endif</div></div>@endif
            </section>
        </main>
    </div>
</div>
<div class="modal-backdrop" id="uploadModal">
    <div class="modal-card">
        <div class="modal-head">
            <h2>Upload Excel</h2>
            <button class="close-btn" type="button" id="closeUploadModal" aria-label="Tutup modal"><svg viewBox="0 0 24 24"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg></button>
        </div>
        <form class="modal-body" method="POST" action="{{ route('penilaian.upload') }}" enctype="multipart/form-data">
            @csrf
            <div class="upload-box">
                <label for="excelFile">File Creator Live Performance</label>
                <input id="excelFile" type="file" name="file" accept=".xlsx" required>
            </div>
            <div class="modal-actions">
                <button class="secondary-btn" type="button" id="cancelUploadModal">Batal</button>
                <button class="primary-btn" type="submit"><svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m17 8-5-5-5 5"/><path d="M12 3v12"/></svg>Upload Excel</button>
            </div>
        </form>
    </div>
</div>
<div class="modal-backdrop" id="deleteModal">
    <div class="modal-card">
        <div class="modal-head">
            <h2>Hapus Penilaian?</h2>
            <button class="close-btn" type="button" id="closeDeleteModal" aria-label="Tutup modal"><svg viewBox="0 0 24 24"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg></button>
        </div>
        <div class="modal-body">
            <p id="deleteModalText">Data penilaian terpilih akan dihapus permanen.</p>
            <div class="modal-actions">
                <button class="secondary-btn" type="button" id="cancelDeleteModal">Batal</button>
                <button class="danger-btn" type="button" id="confirmDeleteButton">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>
<script>
const toggle=document.getElementById('sidebarToggle');if(localStorage.getItem('sidebar-collapsed')==='true'){document.body.classList.add('sidebar-collapsed')}document.documentElement.classList.remove('sidebar-collapsed-ready');document.body.style.visibility='visible';toggle.addEventListener('click',()=>{document.body.classList.toggle('sidebar-collapsed');localStorage.setItem('sidebar-collapsed',document.body.classList.contains('sidebar-collapsed')?'true':'false')});
const uploadModal=document.getElementById('uploadModal'),openUploadModal=document.getElementById('openUploadModal'),closeUploadModal=document.getElementById('closeUploadModal'),cancelUploadModal=document.getElementById('cancelUploadModal'),excelFile=document.getElementById('excelFile');function showUploadModal(){uploadModal.classList.add('show');excelFile.focus()}function hideUploadModal(){uploadModal.classList.remove('show')}openUploadModal.addEventListener('click',showUploadModal);closeUploadModal.addEventListener('click',hideUploadModal);cancelUploadModal.addEventListener('click',hideUploadModal);uploadModal.addEventListener('click',event=>{if(event.target===uploadModal)hideUploadModal()});
const bulkDeleteForm=document.getElementById('bulkDeleteForm'),bulkDeleteButton=document.getElementById('bulkDeleteButton'),selectAllEvaluations=document.getElementById('selectAllEvaluations'),evaluationChecks=[...document.querySelectorAll('.row-check')],deleteModal=document.getElementById('deleteModal'),deleteModalText=document.getElementById('deleteModalText');function selectedEvaluationCount(){return evaluationChecks.filter(check=>check.checked).length}function refreshBulkState(){const selected=selectedEvaluationCount();bulkDeleteButton.disabled=selected===0;if(selectAllEvaluations){selectAllEvaluations.checked=evaluationChecks.length>0&&selected===evaluationChecks.length;selectAllEvaluations.indeterminate=selected>0&&selected<evaluationChecks.length}}if(selectAllEvaluations){selectAllEvaluations.addEventListener('change',()=>{evaluationChecks.forEach(check=>{check.checked=selectAllEvaluations.checked});refreshBulkState()})}evaluationChecks.forEach(check=>check.addEventListener('change',refreshBulkState));bulkDeleteButton.addEventListener('click',()=>{const selected=selectedEvaluationCount();if(selected===0)return;deleteModalText.textContent=`${selected} data penilaian terpilih akan dihapus permanen.`;deleteModal.classList.add('show')});document.getElementById('closeDeleteModal').addEventListener('click',()=>deleteModal.classList.remove('show'));document.getElementById('cancelDeleteModal').addEventListener('click',()=>deleteModal.classList.remove('show'));document.getElementById('confirmDeleteButton').addEventListener('click',()=>bulkDeleteForm.submit());deleteModal.addEventListener('click',event=>{if(event.target===deleteModal)deleteModal.classList.remove('show')});refreshBulkState();
</script>
</body>
</html>
