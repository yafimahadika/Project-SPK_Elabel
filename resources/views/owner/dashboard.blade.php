@extends('owner.layout')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Owner')
@section('page_description', 'Ringkasan hasil keputusan talent live streaming E-Label.')

@section('content')
@php
    $rupiah = fn ($value) => 'Rp' . number_format((int) $value, 0, ',', '.');
@endphp
<section class="panel">
    <div class="panel-head"><div><h2>Ringkasan Performa</h2><p>Data diambil dari hasil akhir proses Fuzzy Inference System.</p></div></div>
    <div class="stats-grid">
        <div class="stat"><span>Total Talent</span><strong>{{ number_format($stats['total_talent'], 0, ',', '.') }}</strong></div>
        <div class="stat"><span>Total Live</span><strong>{{ number_format($stats['total_live'], 0, ',', '.') }}</strong></div>
        <div class="stat"><span>Total GMV</span><strong>{{ $rupiah($stats['total_gmv']) }}</strong></div>
        <div class="stat"><span>Rata-rata Skor</span><strong>{{ number_format($stats['avg_score'], 2, ',', '.') }}</strong></div>
        <div class="stat"><span>Talent Terbaik</span><strong>{{ $stats['best_talent'] }}</strong></div>
    </div>
</section>

<section class="panel">
    <div class="panel-head"><div><h2>Top 5 Talent</h2><p>Ranking rata-rata skor fuzzy tertinggi.</p></div></div>
    @if($topRankings->count() > 0)
        <div class="chart-list">
            @foreach($topRankings as $item)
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
    <div class="panel-head"><div><h2>Kategori Hasil</h2><p>Komposisi kategori performa talent.</p></div></div>
    <div class="category-grid">
        @foreach($categoryItems as $category => $count)
            <div class="stat"><span>{{ $category }}</span><strong>{{ number_format($count, 0, ',', '.') }}</strong></div>
        @endforeach
    </div>
</section>
@endsection
