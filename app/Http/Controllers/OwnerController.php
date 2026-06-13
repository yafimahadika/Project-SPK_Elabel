<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OwnerController extends Controller
{
    public function dashboard(): View
    {
        $results = DB::table('fuzzy_results')->get();
        $topRankings = DB::table('fuzzy_results')
            ->selectRaw('COALESCE(talent_name, "-") as talent_name')
            ->selectRaw('AVG(final_score) as final_score')
            ->groupByRaw('COALESCE(talent_name, "-")')
            ->orderByDesc('final_score')
            ->limit(5)
            ->get()
            ->map(fn ($row) => [
                'name' => $row->talent_name,
                'score' => round((float) $row->final_score, 2),
                'percent' => max(0, min(100, (float) $row->final_score)),
            ]);

        $categoryItems = ['Sangat Baik' => 0, 'Baik' => 0, 'Cukup' => 0, 'Kurang' => 0];

        foreach ($results as $row) {
            $categoryItems[$this->category((float) $row->final_score)]++;
        }

        return view('owner.dashboard', [
            'stats' => [
                'total_talent' => DB::table('talents')->count(),
                'total_live' => (int) $results->sum('live_count'),
                'total_gmv' => (int) $results->sum('total_gmv'),
                'avg_score' => round((float) $results->avg('final_score'), 2),
                'best_talent' => $topRankings->first()['name'] ?? '-',
            ],
            'topRankings' => $topRankings,
            'categoryItems' => $categoryItems,
        ]);
    }

    public function ranking(Request $request): View
    {
        $filters = $this->filters($request);
        $baseQuery = $this->resultQuery($filters);

        $rankings = (clone $baseQuery)
            ->selectRaw('COALESCE(talent_name, "-") as talent_name')
            ->selectRaw('COUNT(*) as total_days')
            ->selectRaw('SUM(live_count) as live_count')
            ->selectRaw('SUM(duration_seconds) as duration_seconds')
            ->selectRaw('SUM(total_gmv) as total_gmv')
            ->selectRaw('SUM(total_items_sold) as total_items_sold')
            ->selectRaw('SUM(total_views) as total_views')
            ->selectRaw('SUM(total_product_clicks) as total_product_clicks')
            ->selectRaw('SUM(total_engagement) as total_engagement')
            ->selectRaw('AVG(final_score) as final_score')
            ->selectRaw('MAX(final_score) as best_score')
            ->groupByRaw('COALESCE(talent_name, "-")')
            ->orderByDesc('final_score')
            ->paginate(10)
            ->withQueryString();

        $rankings->getCollection()->transform(function ($row, $index) use ($rankings) {
            $row->rank = ($rankings->currentPage() - 1) * $rankings->perPage() + $index + 1;
            $row->final_score = round((float) $row->final_score, 2);
            $row->best_score = round((float) $row->best_score, 2);
            $row->category = $this->category($row->final_score);

            return $row;
        });

        $topCharts = (clone $baseQuery)
            ->selectRaw('COALESCE(talent_name, "-") as talent_name')
            ->selectRaw('AVG(final_score) as final_score')
            ->groupByRaw('COALESCE(talent_name, "-")')
            ->orderByDesc('final_score')
            ->limit(5)
            ->get()
            ->map(fn ($row) => [
                'name' => $row->talent_name,
                'score' => round((float) $row->final_score, 2),
                'percent' => max(0, min(100, (float) $row->final_score)),
            ]);

        return view('owner.ranking', [
            'rankings' => $rankings,
            'topCharts' => $topCharts,
            ...$filters,
        ]);
    }

    public function reports(Request $request): View
    {
        $filters = $this->filters($request);
        $reports = $this->reportQuery($filters)
            ->orderByDesc('result_date')
            ->orderByDesc('final_score')
            ->paginate(10)
            ->withQueryString();

        $allRows = $this->reportQuery($filters)->get();

        return view('owner.reports', [
            'reports' => $reports,
            'stats' => [
                'total_rows' => $allRows->count(),
                'total_live' => (int) $allRows->sum('live_count'),
                'total_gmv' => (int) $allRows->sum('total_gmv'),
                'avg_score' => round((float) $allRows->avg('final_score'), 2),
                'best_talent' => $allRows->sortByDesc('final_score')->first()->talent_name ?? '-',
            ],
            ...$filters,
        ]);
    }

    public function exportReports(Request $request): Response
    {
        $rows = $this->reportQuery($this->filters($request))
            ->orderByDesc('result_date')
            ->orderByDesc('final_score')
            ->get();

        $handle = fopen('php://temp', 'w+');
        fputcsv($handle, ['Tanggal', 'Talent', 'Jumlah Live', 'Durasi Detik', 'GMV', 'Item Terjual', 'Views', 'Product Clicks', 'Engagement', 'Skor Akhir', 'Kategori']);

        foreach ($rows as $row) {
            fputcsv($handle, [$row->result_date, $row->talent_name, $row->live_count, $row->duration_seconds, $row->total_gmv, $row->total_items_sold, $row->total_views, $row->total_product_clicks, $row->total_engagement, $row->final_score, $row->category]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan-owner-talent.csv"',
        ]);
    }

    private function filters(Request $request): array
    {
        return [
            'search' => trim((string) $request->query('search', '')),
            'dateFrom' => trim((string) $request->query('date_from', '')),
            'dateTo' => trim((string) $request->query('date_to', '')),
            'category' => trim((string) $request->query('category', '')),
        ];
    }

    private function resultQuery(array $filters)
    {
        $query = DB::table('fuzzy_results');

        if ($filters['search'] !== '') {
            $query->where('talent_name', 'like', "%{$filters['search']}%");
        }

        if ($filters['dateFrom'] !== '') {
            $query->whereDate('result_date', '>=', $filters['dateFrom']);
        }

        if ($filters['dateTo'] !== '') {
            $query->whereDate('result_date', '<=', $filters['dateTo']);
        }

        return $query;
    }

    private function reportQuery(array $filters)
    {
        $query = $this->resultQuery($filters);

        if (in_array($filters['category'], ['Sangat Baik', 'Baik', 'Cukup', 'Kurang'], true)) {
            $query->where('category', $filters['category']);
        }

        return $query;
    }

    private function category(float $score): string
    {
        if ($score >= 85) {
            return 'Sangat Baik';
        }

        if ($score >= 70) {
            return 'Baik';
        }

        if ($score >= 55) {
            return 'Cukup';
        }

        return 'Kurang';
    }
}
