<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RankingController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $dateFrom = trim((string) $request->query('date_from', ''));
        $dateTo = trim((string) $request->query('date_to', ''));

        $baseQuery = DB::table('fuzzy_results');

        if ($search !== '') {
            $baseQuery->where('talent_name', 'like', "%{$search}%");
        }

        if ($dateFrom !== '') {
            $baseQuery->whereDate('result_date', '>=', $dateFrom);
        }

        if ($dateTo !== '') {
            $baseQuery->whereDate('result_date', '<=', $dateTo);
        }

        $rankingQuery = clone $baseQuery;
        $rankings = $rankingQuery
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
            $rank = ($rankings->currentPage() - 1) * $rankings->perPage() + $index + 1;
            $row->rank = $rank;
            $row->final_score = round((float) $row->final_score, 2);
            $row->best_score = round((float) $row->best_score, 2);
            $row->category = $this->category($row->final_score);
            $row->percent = max(0, min(100, $row->final_score));

            return $row;
        });

        $allRows = (clone $baseQuery)
            ->select('talent_name', 'final_score', 'total_gmv')
            ->orderByDesc('final_score')
            ->get();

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

        return view('rankings.index', [
            'rankings' => $rankings,
            'chartItems' => $topCharts,
            'stats' => [
                'total_talent' => $rankings->total(),
                'best_talent' => $topCharts->first()['name'] ?? '-',
                'best_score' => $topCharts->first()['score'] ?? 0,
                'total_gmv' => (int) $allRows->sum('total_gmv'),
            ],
            'search' => $search,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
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
