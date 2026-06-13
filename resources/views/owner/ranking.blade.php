@extends('owner.layout')

@section('title', 'Ranking')
@section('page_title', 'Ranking Talent')
@section('page_description', 'Peringkat talent berdasarkan hasil akhir proses fuzzy.')

@section('content')
@php
    $rupiah = fn ($value) => 'Rp' . number_format((int) $value, 0, ',', '.');
    $duration = fn ($seconds) => floor($seconds / 3600) . 'j ' . floor(($seconds % 3600) / 60) . 'm';
@endphp
<section class="panel">
    <div class="panel-head"><div><h2>Top 5 Talent</h2><p>Grafik ringkas talent dengan skor rata-rata tertinggi.</p></div></div>
    @if($topCharts->count() > 0)
        <div class="chart-list">
            @foreach($topCharts as $item)
                <div class="chart-row">
                    <div class="chart-name">{{ $item['name'] }}</div>
                    <div class="chart-track"><div class="chart-fill" style="width: {{ $item['percent'] }}%"></div></div>
                    <div class="chart-score">{{ number_format($item['score'], 2, ',', '.') }}</div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">Belum ada hasil fuzzy untuk ditampilkan.</div>
    @endif
</section>

<section class="panel">
    <div class="panel-head"><div><h2>Daftar Ranking</h2><p>Owner hanya dapat melihat data hasil keputusan.</p></div></div>
    <div class="toolbar">
        <form class="search-form" method="GET" action="{{ route('owner.ranking') }}">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari talent">
            <input type="date" name="date_from" value="{{ $dateFrom }}">
            <input type="date" name="date_to" value="{{ $dateTo }}">
            <button class="primary-btn" type="submit"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>Cari</button>
            @if($search !== '' || $dateFrom !== '' || $dateTo !== '')
                <a class="light-btn" href="{{ route('owner.ranking') }}">Reset</a>
            @endif
        </form>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Rank</th><th>Talent</th><th>Hari Dinilai</th><th>Total Live</th><th>Durasi</th><th>GMV</th><th>Item</th><th>Views</th><th>Clicks</th><th>Engagement</th><th>Rata-rata Skor</th><th>Skor Terbaik</th><th>Kategori</th></tr></thead>
            <tbody>
            @forelse($rankings as $item)
                <tr>
                    <td><span class="rank {{ $item->rank <= 3 ? 'top' : '' }}">{{ $item->rank }}</span></td>
                    <td>{{ $item->talent_name ?: '-' }}</td>
                    <td>{{ number_format($item->total_days, 0, ',', '.') }}</td>
                    <td>{{ number_format($item->live_count, 0, ',', '.') }}</td>
                    <td>{{ $duration($item->duration_seconds) }}</td>
                    <td>{{ $rupiah($item->total_gmv) }}</td>
                    <td>{{ number_format($item->total_items_sold, 0, ',', '.') }}</td>
                    <td>{{ number_format($item->total_views, 0, ',', '.') }}</td>
                    <td>{{ number_format($item->total_product_clicks, 0, ',', '.') }}</td>
                    <td>{{ number_format($item->total_engagement, 0, ',', '.') }}</td>
                    <td><span class="score">{{ number_format($item->final_score, 2, ',', '.') }}</span></td>
                    <td>{{ number_format($item->best_score, 2, ',', '.') }}</td>
                    <td><span class="badge">{{ $item->category }}</span></td>
                </tr>
            @empty
                <tr><td colspan="13"><div class="empty-state">Belum ada ranking. Admin perlu menjalankan Proses Fuzzy terlebih dahulu.</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($rankings->count() > 0)
        <div class="pagination-wrap">
            <div>Menampilkan {{ $rankings->firstItem() }}-{{ $rankings->lastItem() }} dari {{ $rankings->total() }} data</div>
            <div class="pagination-links">
                @if($rankings->onFirstPage())<span class="page-disabled">Prev</span>@else<a class="page-link" href="{{ $rankings->previousPageUrl() }}">Prev</a>@endif
                @foreach($rankings->getUrlRange(1,$rankings->lastPage()) as $page=>$url)
                    @if($page===$rankings->currentPage())<span class="page-active">{{ $page }}</span>@else<a class="page-link" href="{{ $url }}">{{ $page }}</a>@endif
                @endforeach
                @if($rankings->hasMorePages())<a class="page-link" href="{{ $rankings->nextPageUrl() }}">Next</a>@else<span class="page-disabled">Next</span>@endif
            </div>
        </div>
    @endif
</section>
@endsection
