<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->filters($request);
        $query = $this->reportQuery($filters);

        $reports = $query
            ->orderByDesc('result_date')
            ->orderByDesc('final_score')
            ->paginate(10)
            ->withQueryString();

        $allRows = $this->reportQuery($filters)->get();

        return view('reports.index', [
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

    public function export(Request $request): Response
    {
        $filters = $this->filters($request);
        $rows = $this->reportQuery($filters)
            ->orderByDesc('result_date')
            ->orderByDesc('final_score')
            ->get();

        $handle = fopen('php://temp', 'w+');
        fputcsv($handle, [
            'Tanggal',
            'Talent',
            'Jumlah Live',
            'Durasi Detik',
            'GMV',
            'Item Terjual',
            'Views',
            'Product Clicks',
            'Engagement',
            'Skor Akhir',
            'Kategori',
        ]);

        foreach ($rows as $row) {
            fputcsv($handle, [
                $row->result_date,
                $row->talent_name,
                $row->live_count,
                $row->duration_seconds,
                $row->total_gmv,
                $row->total_items_sold,
                $row->total_views,
                $row->total_product_clicks,
                $row->total_engagement,
                $row->final_score,
                $row->category,
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan-ranking-talent.csv"',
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

    private function reportQuery(array $filters)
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

        if (in_array($filters['category'], ['Sangat Baik', 'Baik', 'Cukup', 'Kurang'], true)) {
            $query->where('category', $filters['category']);
        }

        return $query;
    }
}
