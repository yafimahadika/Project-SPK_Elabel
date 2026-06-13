<?php

namespace App\Http\Controllers;

use App\Support\XlsxReader;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class PenilaianController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $dateFrom = trim((string) $request->query('date_from', ''));
        $dateTo = trim((string) $request->query('date_to', ''));

        $baseQuery = DB::table('evaluations');

        if ($search !== '') {
            $baseQuery->where(function ($query) use ($search) {
                $query
                    ->where('livestream_title', 'like', "%{$search}%")
                    ->orWhere('talent_name', 'like', "%{$search}%");
            });
        }

        if ($dateFrom !== '') {
            $baseQuery->whereDate('start_time', '>=', $dateFrom);
        }

        if ($dateTo !== '') {
            $baseQuery->whereDate('start_time', '<=', $dateTo);
        }

        $evaluations = $baseQuery
            ->selectRaw('DATE(start_time) as live_date')
            ->selectRaw('COALESCE(talent_name, "-") as talent_name')
            ->selectRaw('COUNT(*) as live_count')
            ->selectRaw('SUM(duration_seconds) as duration_seconds')
            ->selectRaw('SUM(attributed_gmv) as attributed_gmv')
            ->selectRaw('SUM(attributed_items_sold) as attributed_items_sold')
            ->selectRaw('SUM(customers) as customers')
            ->selectRaw('SUM(attributed_orders) as attributed_orders')
            ->selectRaw('SUM(views) as views')
            ->selectRaw('SUM(live_impressions) as live_impressions')
            ->selectRaw('SUM(gmv_per_hour) as gmv_per_hour')
            ->selectRaw('SUM(product_clicks) as product_clicks')
            ->selectRaw('SUM(product_impressions) as product_impressions')
            ->selectRaw('SUM(new_followers) as new_followers')
            ->selectRaw('SUM(likes) as likes')
            ->selectRaw('SUM(comments) as comments')
            ->selectRaw('SUM(shares) as shares')
            ->selectRaw('AVG(score) as score')
            ->groupByRaw('DATE(start_time), COALESCE(talent_name, "-")')
            ->orderByDesc('live_date')
            ->paginate(10)
            ->withQueryString();

        $evaluations->getCollection()->transform(function ($row) {
            $row->score = round((float) $row->score, 2);
            $row->category = $this->category($row->score);

            return $row;
        });

        $stats = [
            'total' => DB::table('evaluations')->count(),
            'gmv' => (int) DB::table('evaluations')->sum('attributed_gmv'),
            'avg_score' => round((float) DB::table('evaluations')->avg('score'), 2),
            'best' => DB::table('evaluations')->orderByDesc('score')->value('talent_name') ?? '-',
        ];

        return view('evaluations.index', [
            'evaluations' => $evaluations,
            'stats' => $stats,
            'search' => $search,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }

    public function upload(Request $request, XlsxReader $reader): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx', 'max:5120'],
        ], [
            'file.required' => 'File Excel wajib dipilih.',
            'file.mimes' => 'File harus berformat .xlsx dari TikTok Studio.',
        ]);

        try {
            $rows = $reader->rows($validated['file']->getRealPath());
            $import = $this->prepareImportRows($rows, $validated['file']->getClientOriginalName());
        } catch (RuntimeException $exception) {
            return back()->withErrors(['file' => $exception->getMessage()]);
        }

        if ($import === []) {
            return back()->withErrors(['file' => 'Tidak ada data livestream yang bisa diimpor.']);
        }

        DB::transaction(function () use ($import) {
            foreach ($import as $row) {
                DB::table('evaluations')->updateOrInsert(
                    [
                        'livestream_title' => $row['livestream_title'],
                        'start_time' => $row['start_time'],
                    ],
                    [
                        ...$row,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        });

        return redirect()
            ->route('penilaian.index')
            ->with('success', count($import) . ' data penilaian berhasil diimpor dari Excel.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'groups' => ['required', 'array', 'min:1'],
            'groups.*' => ['string'],
        ], [
            'groups.required' => 'Pilih minimal satu data penilaian untuk dihapus.',
            'groups.min' => 'Pilih minimal satu data penilaian untuk dihapus.',
        ]);

        $deleted = 0;

        DB::transaction(function () use ($validated, &$deleted) {
            foreach ($validated['groups'] as $group) {
                [$date, $talentName] = array_pad(explode('|', $group, 2), 2, '-');

                $query = DB::table('evaluations')->whereDate('start_time', $date);

                if ($talentName === '-') {
                    $query->whereNull('talent_name');
                } else {
                    $query->where('talent_name', $talentName);
                }

                $deleted += $query->delete();
            }
        });

        return redirect()
            ->route('penilaian.index')
            ->with('success', "{$deleted} data penilaian berhasil dihapus.");
    }

    private function prepareImportRows(array $rows, string $sourceFile): array
    {
        $period = $rows[0][0] ?? null;
        $headerIndex = null;
        $headers = [];

        foreach ($rows as $index => $row) {
            if (($row[0] ?? '') === 'Livestream' && in_array('Start time', $row, true)) {
                $headerIndex = $index;
                $headers = array_map(fn ($value) => trim((string) $value), $row);
                break;
            }
        }

        if ($headerIndex === null) {
            throw new RuntimeException('Header TikTok Studio tidak ditemukan. Pastikan file berasal dari Creator Live Performance.');
        }

        $records = [];

        foreach (array_slice($rows, $headerIndex + 1) as $row) {
            if (trim((string) ($row[0] ?? '')) === '') {
                continue;
            }

            $item = $this->mapRow($headers, $row, $period, $sourceFile);

            if ($item) {
                $records[] = $item;
            }
        }

        return $this->scoreRows($records);
    }

    private function mapRow(array $headers, array $row, ?string $period, string $sourceFile): ?array
    {
        $data = [];

        foreach ($headers as $index => $header) {
            if ($header !== '') {
                $data[$header] = $row[$index] ?? '';
            }
        }

        if (empty($data['Livestream']) || empty($data['Start time'])) {
            return null;
        }

        $startTime = Carbon::parse($data['Start time']);
        $schedule = $this->matchSchedule($startTime);

        return [
            'live_schedule_id' => $schedule?->id,
            'talent_id' => $schedule?->talent_id,
            'talent_name' => $schedule?->nama_talent,
            'livestream_title' => mb_substr((string) $data['Livestream'], 0, 190),
            'start_time' => $startTime->format('Y-m-d H:i:s'),
            'duration_seconds' => $this->number($data['Duration'] ?? 0),
            'attributed_gmv' => $this->money($data['Attributed GMV'] ?? 0),
            'attributed_items_sold' => $this->number($data['Attributed items sold'] ?? 0),
            'customers' => $this->number($data['Customers'] ?? 0),
            'attributed_orders' => $this->number($data['Attributed orders'] ?? 0),
            'views' => $this->number($data['Views'] ?? 0),
            'live_impressions' => $this->number($data['LIVE impressions'] ?? 0),
            'gmv_per_hour' => $this->money($data['GMV Per Hour'] ?? 0),
            'ctr' => $this->decimal($data['CTR'] ?? 0),
            'live_ctr' => $this->decimal($data['LIVE CTR'] ?? 0),
            'sku_order_rate' => $this->decimal($data['SKU order rate'] ?? 0),
            'product_clicks' => $this->number($data['Product clicks'] ?? 0),
            'product_impressions' => $this->number($data['Product impressions'] ?? 0),
            'new_followers' => $this->number($data['New followers'] ?? 0),
            'likes' => $this->number($data['Likes'] ?? 0),
            'comments' => $this->number($data['Comments'] ?? 0),
            'shares' => $this->number($data['Shares'] ?? 0),
            'score' => 0,
            'category' => 'Kurang',
            'import_period' => $period,
            'source_file' => mb_substr($sourceFile, 0, 190),
            'raw_payload' => json_encode($data),
        ];
    }

    private function scoreRows(array $rows): array
    {
        $max = [
            'gmv_per_hour' => max(1, ...array_column($rows, 'gmv_per_hour')),
            'attributed_items_sold' => max(1, ...array_column($rows, 'attributed_items_sold')),
            'views' => max(1, ...array_column($rows, 'views')),
            'product_clicks' => max(1, ...array_column($rows, 'product_clicks')),
            'likes' => max(1, ...array_column($rows, 'likes')),
            'comments' => max(1, ...array_column($rows, 'comments')),
            'shares' => max(1, ...array_column($rows, 'shares')),
        ];

        foreach ($rows as &$row) {
            $score = 0;
            $score += ($row['gmv_per_hour'] / $max['gmv_per_hour']) * 30;
            $score += ($row['attributed_items_sold'] / $max['attributed_items_sold']) * 20;
            $score += ($row['views'] / $max['views']) * 15;
            $score += ($row['product_clicks'] / $max['product_clicks']) * 15;
            $score += ($row['likes'] / $max['likes']) * 10;
            $score += (($row['comments'] + $row['shares']) / max(1, $max['comments'] + $max['shares'])) * 10;

            $row['score'] = round($score, 2);
            $row['category'] = $this->category($row['score']);
        }

        return $rows;
    }

    private function matchSchedule(Carbon $startTime): ?object
    {
        $time = $startTime->format('H:i:s');

        return DB::table('live_schedules')
            ->join('talents', 'live_schedules.talent_id', '=', 'talents.id')
            ->select('live_schedules.id', 'live_schedules.talent_id', 'talents.nama_talent')
            ->whereDate('live_schedules.tanggal_live', $startTime->toDateString())
            ->whereTime('live_schedules.jam_mulai', '<=', $time)
            ->whereTime('live_schedules.jam_selesai', '>=', $time)
            ->first();
    }

    private function money(mixed $value): int
    {
        return $this->number(str_replace(['Rp', '.'], '', (string) $value));
    }

    private function number(mixed $value): int
    {
        return (int) preg_replace('/[^0-9]/', '', (string) $value);
    }

    private function decimal(mixed $value): float
    {
        return (float) str_replace(',', '.', (string) $value);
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
