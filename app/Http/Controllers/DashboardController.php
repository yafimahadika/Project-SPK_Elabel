<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $talentTable = $this->firstExistingTable(['talents', 'employees', 'karyawan']);
        $scheduleTable = $this->firstExistingTable(['live_schedules', 'jadwal_live', 'schedules']);
        $evaluationTable = $this->firstExistingTable(['evaluations', 'penilaian', 'nilai_talent']);
        $resultTable = $this->firstExistingTable(['fuzzy_results', 'hasil_fuzzy', 'rankings']);

        $rankingChart = $this->rankingChart($resultTable);
        $categoryChart = $this->categoryChart($resultTable);

        return view('dashboard', [
            'stats' => [
                'total_talent' => $this->countRows($talentTable),
                'today_schedules' => $this->countTodaySchedules($scheduleTable),
                'monthly_evaluations' => $this->countCurrentMonthRows($evaluationTable),
                'best_ranking' => $rankingChart[0]['name'] ?? '-',
            ],
            'rankingChart' => $rankingChart,
            'categoryChart' => $categoryChart,
            'hasResultData' => count($rankingChart) > 0,
        ]);
    }

    private function firstExistingTable(array $tables): ?string
    {
        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                return $table;
            }
        }

        return null;
    }

    private function countRows(?string $table): int
    {
        if (! $table) {
            return 0;
        }

        return DB::table($table)->count();
    }

    private function countTodaySchedules(?string $table): int
    {
        if (! $table) {
            return 0;
        }

        $dateColumn = $this->firstExistingColumn($table, ['tanggal_live', 'tanggal', 'date', 'scheduled_at', 'start_time', 'created_at']);

        if (! $dateColumn) {
            return DB::table($table)->count();
        }

        return DB::table($table)
            ->whereDate($dateColumn, Carbon::today())
            ->count();
    }

    private function countCurrentMonthRows(?string $table): int
    {
        if (! $table) {
            return 0;
        }

        $dateColumn = $this->firstExistingColumn($table, ['tanggal', 'date', 'evaluated_at', 'created_at']);

        if (! $dateColumn) {
            return DB::table($table)->count();
        }

        return DB::table($table)
            ->whereYear($dateColumn, Carbon::now()->year)
            ->whereMonth($dateColumn, Carbon::now()->month)
            ->count();
    }

    private function rankingChart(?string $table): array
    {
        if (! $table) {
            return [];
        }

        $scoreColumn = $this->firstExistingColumn($table, ['final_score', 'nilai_akhir', 'score', 'nilai', 'hasil']);
        $nameColumn = $this->firstExistingColumn($table, ['talent_name', 'employee_name', 'nama_talent', 'nama_karyawan', 'name']);

        if (! $scoreColumn) {
            return [];
        }

        return DB::table($table)
            ->select($nameColumn ? [$nameColumn, $scoreColumn] : [$scoreColumn])
            ->orderByDesc($scoreColumn)
            ->limit(5)
            ->get()
            ->map(function ($row, $index) use ($nameColumn, $scoreColumn) {
                $score = (float) $row->{$scoreColumn};

                return [
                    'name' => $nameColumn ? $row->{$nameColumn} : 'Talent ' . ($index + 1),
                    'score' => round($score, 2),
                    'percent' => max(0, min(100, $score)),
                ];
            })
            ->toArray();
    }

    private function categoryChart(?string $table): array
    {
        $categories = [
            'Sangat Baik' => ['count' => 0, 'percent' => 0, 'color' => '#0b33ff'],
            'Baik' => ['count' => 0, 'percent' => 0, 'color' => '#22c55e'],
            'Cukup' => ['count' => 0, 'percent' => 0, 'color' => '#f59e0b'],
            'Kurang' => ['count' => 0, 'percent' => 0, 'color' => '#ef4444'],
        ];

        if (! $table) {
            return ['total' => 0, 'items' => $categories, 'gradient' => '#e7ecff 0 100%'];
        }

        $scoreColumn = $this->firstExistingColumn($table, ['final_score', 'nilai_akhir', 'score', 'nilai', 'hasil']);

        if (! $scoreColumn) {
            return ['total' => 0, 'items' => $categories, 'gradient' => '#e7ecff 0 100%'];
        }

        $scores = DB::table($table)->pluck($scoreColumn);

        foreach ($scores as $score) {
            $score = (float) $score;

            if ($score >= 85) {
                $categories['Sangat Baik']['count']++;
            } elseif ($score >= 70) {
                $categories['Baik']['count']++;
            } elseif ($score >= 55) {
                $categories['Cukup']['count']++;
            } else {
                $categories['Kurang']['count']++;
            }
        }

        $total = $scores->count();
        $cursor = 0;
        $segments = [];

        foreach ($categories as $name => $category) {
            $percent = $total > 0 ? round(($category['count'] / $total) * 100) : 0;
            $categories[$name]['percent'] = $percent;
            $next = $cursor + $percent;

            if ($percent > 0) {
                $segments[] = "{$category['color']} {$cursor}% {$next}%";
            }

            $cursor = $next;
        }

        return [
            'total' => $total,
            'items' => $categories,
            'gradient' => $segments ? implode(', ', $segments) : '#e7ecff 0 100%',
        ];
    }

    private function firstExistingColumn(string $table, array $columns): ?string
    {
        $existingColumns = Schema::getColumnListing($table);

        foreach ($columns as $column) {
            if (in_array($column, $existingColumns, true)) {
                return $column;
            }
        }

        return null;
    }
}
