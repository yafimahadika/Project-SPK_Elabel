<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FuzzyController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $dateFrom = trim((string) $request->query('date_from', ''));
        $dateTo = trim((string) $request->query('date_to', ''));

        $query = DB::table('fuzzy_results');

        if ($search !== '') {
            $query->where('talent_name', 'like', "%{$search}%");
        }

        if ($dateFrom !== '') {
            $query->whereDate('result_date', '>=', $dateFrom);
        }

        if ($dateTo !== '') {
            $query->whereDate('result_date', '<=', $dateTo);
        }

        $results = $query
            ->orderByDesc('result_date')
            ->orderByDesc('final_score')
            ->paginate(10)
            ->withQueryString();

        return view('fuzzy.index', [
            'results' => $results,
            'stats' => [
                'total' => DB::table('fuzzy_results')->count(),
                'best' => DB::table('fuzzy_results')->orderByDesc('final_score')->value('talent_name') ?? '-',
                'avg_score' => round((float) DB::table('fuzzy_results')->avg('final_score'), 2),
                'criteria' => DB::table('criteria')->where('status', 'aktif')->count(),
            ],
            'search' => $search,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }

    public function process(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ], [
            'date_to.after_or_equal' => 'Tanggal selesai harus sama dengan atau setelah tanggal mulai.',
        ]);

        $criteria = DB::table('criteria')
            ->where('status', 'aktif')
            ->orderBy('code')
            ->get();

        if ($criteria->isEmpty()) {
            return back()->withErrors(['criteria' => 'Belum ada kriteria aktif untuk proses fuzzy.']);
        }

        $rows = $this->evaluationRows($validated['date_from'] ?? null, $validated['date_to'] ?? null);

        if ($rows->isEmpty()) {
            return back()->withErrors(['evaluations' => 'Belum ada data penilaian pada rentang tanggal tersebut.']);
        }

        $processed = 0;

        DB::transaction(function () use ($rows, $criteria, &$processed) {
            foreach ($rows as $row) {
                $breakdown = [];
                $score = 0;

                foreach ($criteria as $criterion) {
                    $value = $this->criterionValue($row, $criterion->source_column);
                    $membership = $this->membership($value, $criterion);
                    $crisp = ($membership['rendah'] * 35) + ($membership['sedang'] * 70) + ($membership['tinggi'] * 100);
                    $weighted = $crisp * ((float) $criterion->weight / 100);
                    $score += $weighted;

                    $breakdown[] = [
                        'code' => $criterion->code,
                        'name' => $criterion->name,
                        'source' => $criterion->source_column,
                        'value' => $value,
                        'weight' => (float) $criterion->weight,
                        'membership' => $membership,
                        'crisp' => round($crisp, 2),
                        'weighted' => round($weighted, 2),
                    ];
                }

                $finalScore = round($score, 2);

                DB::table('fuzzy_results')->updateOrInsert(
                    [
                        'result_date' => $row->result_date,
                        'talent_name' => $row->talent_name,
                    ],
                    [
                        'talent_id' => $row->talent_id,
                        'live_count' => $row->live_count,
                        'duration_seconds' => $row->duration_seconds,
                        'total_gmv' => $row->total_gmv,
                        'total_items_sold' => $row->total_items_sold,
                        'total_views' => $row->total_views,
                        'total_product_clicks' => $row->total_product_clicks,
                        'total_engagement' => $row->total_engagement,
                        'final_score' => $finalScore,
                        'category' => $this->category($finalScore),
                        'criteria_breakdown' => json_encode($breakdown),
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );

                $processed++;
            }
        });

        return redirect()
            ->route('fuzzy.index')
            ->with('success', "{$processed} data berhasil diproses fuzzy.");
    }

    private function evaluationRows(?string $dateFrom, ?string $dateTo)
    {
        $query = DB::table('evaluations')
            ->selectRaw('DATE(start_time) as result_date')
            ->selectRaw('MAX(talent_id) as talent_id')
            ->selectRaw('COALESCE(talent_name, "-") as talent_name')
            ->selectRaw('COUNT(*) as live_count')
            ->selectRaw('SUM(duration_seconds) as duration_seconds')
            ->selectRaw('SUM(attributed_gmv) as total_gmv')
            ->selectRaw('SUM(gmv_per_hour) as gmv_per_hour')
            ->selectRaw('SUM(attributed_items_sold) as total_items_sold')
            ->selectRaw('SUM(views) as total_views')
            ->selectRaw('SUM(product_clicks) as total_product_clicks')
            ->selectRaw('SUM(likes + comments + shares) as total_engagement')
            ->selectRaw('SUM(likes) as likes')
            ->selectRaw('SUM(comments) as comments')
            ->selectRaw('SUM(shares) as shares')
            ->groupByRaw('DATE(start_time), COALESCE(talent_name, "-")');

        if ($dateFrom) {
            $query->whereDate('start_time', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('start_time', '<=', $dateTo);
        }

        return $query->get();
    }

    private function criterionValue(object $row, string $source): float
    {
        return match ($source) {
            'GMV Per Hour' => (float) $row->gmv_per_hour,
            'Attributed GMV' => (float) $row->total_gmv,
            'Attributed items sold' => (float) $row->total_items_sold,
            'Views' => (float) $row->total_views,
            'Product clicks' => (float) $row->total_product_clicks,
            'Likes' => (float) $row->likes,
            'Comments' => (float) $row->comments,
            'Shares' => (float) $row->shares,
            'Likes + Comments + Shares' => (float) $row->total_engagement,
            default => 0,
        };
    }

    private function membership(float $value, object $criterion): array
    {
        $low = $this->trapezoid($value, (float) $criterion->low_min, (float) $criterion->low_min, (float) $criterion->low_max, (float) $criterion->medium_min);
        $medium = $this->triangle($value, (float) $criterion->low_max, (float) $criterion->medium_min, (float) $criterion->medium_max);
        $high = $this->trapezoid($value, (float) $criterion->medium_max, (float) $criterion->high_min, (float) $criterion->high_max, (float) $criterion->high_max);

        if ($criterion->type === 'cost') {
            return [
                'rendah' => round($high, 4),
                'sedang' => round($medium, 4),
                'tinggi' => round($low, 4),
            ];
        }

        return [
            'rendah' => round($low, 4),
            'sedang' => round($medium, 4),
            'tinggi' => round($high, 4),
        ];
    }

    private function triangle(float $x, float $a, float $b, float $c): float
    {
        if ($x <= $a || $x >= $c) {
            return 0;
        }

        if ($x === $b) {
            return 1;
        }

        return $x < $b ? ($x - $a) / max(1, $b - $a) : ($c - $x) / max(1, $c - $b);
    }

    private function trapezoid(float $x, float $a, float $b, float $c, float $d): float
    {
        if ($x <= $a) {
            return $a === $b ? 1 : 0;
        }

        if ($x >= $d) {
            return $c === $d ? 1 : 0;
        }

        if ($x >= $b && $x <= $c) {
            return 1;
        }

        return $x < $b ? ($x - $a) / max(1, $b - $a) : ($d - $x) / max(1, $d - $c);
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
