@extends('owner.layout')

@section('title', 'Laporan')
@section('page_title', 'Laporan Owner')
@section('page_description', 'Laporan hasil keputusan talent terbaik.')

@section('content')
@php
    $rupiah = fn ($value) => 'Rp' . number_format((int) $value, 0, ',', '.');
    $duration = fn ($seconds) => floor($seconds / 3600) . 'j ' . floor(($seconds % 3600) / 60) . 'm';
@endphp
<section class="panel">
    <div class="panel-head">
        <div><h2>Ringkasan Laporan</h2><p>Rekap hasil penilaian berdasarkan data fuzzy.</p></div>
        <div class="actions">
            <button class="primary-btn" type="button" onclick="window.print()"><svg viewBox="0 0 24 24"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg>Cetak</button>
            <a class="light-btn" href="{{ route('owner.reports.export', request()->query()) }}"><svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="M7 10l5 5 5-5"/><path d="M12 15V3"/></svg>Export CSV</a>
        </div>
    </div>
    <div class="stats-grid">
        <div class="stat"><span>Total Baris</span><strong>{{ number_format($stats['total_rows'], 0, ',', '.') }}</strong></div>
        <div class="stat"><span>Total Live</span><strong>{{ number_format($stats['total_live'], 0, ',', '.') }}</strong></div>
        <div class="stat"><span>Total GMV</span><strong>{{ $rupiah($stats['total_gmv']) }}</strong></div>
        <div class="stat"><span>Rata-rata Skor</span><strong>{{ number_format($stats['avg_score'], 2, ',', '.') }}</strong></div>
        <div class="stat"><span>Talent Terbaik</span><strong>{{ $stats['best_talent'] }}</strong></div>
    </div>
</section>

<section class="panel printable">
    <h2 class="print-title">Laporan Hasil Keputusan Talent</h2>
    <div class="panel-head"><div><h2>Data Laporan</h2><p>Owner dapat melihat dan mencetak laporan tanpa mengubah data.</p></div></div>
    <div class="toolbar">
        <form class="search-form" method="GET" action="{{ route('owner.reports') }}">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari talent">
            <input type="date" name="date_from" value="{{ $dateFrom }}">
            <input type="date" name="date_to" value="{{ $dateTo }}">
            <select name="category">
                <option value="">Semua kategori</option>
                <option value="Sangat Baik" @selected($category === 'Sangat Baik')>Sangat Baik</option>
                <option value="Baik" @selected($category === 'Baik')>Baik</option>
                <option value="Cukup" @selected($category === 'Cukup')>Cukup</option>
                <option value="Kurang" @selected($category === 'Kurang')>Kurang</option>
            </select>
            <button class="primary-btn" type="submit"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>Cari</button>
            @if($search !== '' || $dateFrom !== '' || $dateTo !== '' || $category !== '')
                <a class="light-btn" href="{{ route('owner.reports') }}">Reset</a>
            @endif
        </form>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Tanggal</th><th>Talent</th><th>Live</th><th>Durasi</th><th>GMV</th><th>Item</th><th>Views</th><th>Clicks</th><th>Engagement</th><th>Skor</th><th>Kategori</th></tr></thead>
            <tbody>
            @forelse($reports as $item)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($item->result_date)->format('Y-m-d') }}</td>
                    <td>{{ $item->talent_name ?: '-' }}</td>
                    <td>{{ number_format($item->live_count, 0, ',', '.') }}</td>
                    <td>{{ $duration($item->duration_seconds) }}</td>
                    <td>{{ $rupiah($item->total_gmv) }}</td>
                    <td>{{ number_format($item->total_items_sold, 0, ',', '.') }}</td>
                    <td>{{ number_format($item->total_views, 0, ',', '.') }}</td>
                    <td>{{ number_format($item->total_product_clicks, 0, ',', '.') }}</td>
                    <td>{{ number_format($item->total_engagement, 0, ',', '.') }}</td>
                    <td><span class="score">{{ number_format($item->final_score, 2, ',', '.') }}</span></td>
                    <td><span class="badge">{{ $item->category }}</span></td>
                </tr>
            @empty
                <tr><td colspan="11"><div class="empty-state">Belum ada data laporan. Admin perlu menjalankan Proses Fuzzy terlebih dahulu.</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($reports->count() > 0)
        <div class="pagination-wrap">
            <div>Menampilkan {{ $reports->firstItem() }}-{{ $reports->lastItem() }} dari {{ $reports->total() }} data</div>
            <div class="pagination-links">
                @if($reports->onFirstPage())<span class="page-disabled">Prev</span>@else<a class="page-link" href="{{ $reports->previousPageUrl() }}">Prev</a>@endif
                @foreach($reports->getUrlRange(1,$reports->lastPage()) as $page=>$url)
                    @if($page===$reports->currentPage())<span class="page-active">{{ $page }}</span>@else<a class="page-link" href="{{ $url }}">{{ $page }}</a>@endif
                @endforeach
                @if($reports->hasMorePages())<a class="page-link" href="{{ $reports->nextPageUrl() }}">Next</a>@else<span class="page-disabled">Next</span>@endif
            </div>
        </div>
    @endif
</section>
@endsection
