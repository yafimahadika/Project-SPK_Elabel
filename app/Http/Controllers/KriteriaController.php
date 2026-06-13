<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KriteriaController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));

        $query = DB::table('criteria');

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query
                    ->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('source_column', 'like', "%{$search}%");
            });
        }

        if (in_array($status, ['aktif', 'nonaktif'], true)) {
            $query->where('status', $status);
        }

        $criteria = $query
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        $activeWeight = (float) DB::table('criteria')
            ->where('status', 'aktif')
            ->sum('weight');

        return view('criteria.index', [
            'criteria' => $criteria,
            'stats' => [
                'total' => DB::table('criteria')->count(),
                'active' => DB::table('criteria')->where('status', 'aktif')->count(),
                'inactive' => DB::table('criteria')->where('status', 'nonaktif')->count(),
                'active_weight' => round($activeWeight, 2),
            ],
            'search' => $search,
            'status' => $status,
            'nextCode' => $this->nextCode(),
            'sourceColumns' => $this->sourceColumns(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedCriteria($request);

        DB::table('criteria')->insert([
            ...$validated,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $this->validatedCriteria($request, $id);

        DB::table('criteria')
            ->where('id', $id)
            ->update([
                ...$validated,
                'updated_at' => now(),
            ]);

        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        DB::table('criteria')->where('id', $id)->delete();

        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil dihapus.');
    }

    private function validatedCriteria(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('criteria', 'code')->ignore($id)],
            'name' => ['required', 'string', 'max:120'],
            'source_column' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::in(['benefit', 'cost'])],
            'weight' => ['required', 'numeric', 'min:0', 'max:100'],
            'low_min' => ['required', 'numeric', 'min:0'],
            'low_max' => ['required', 'numeric', 'gte:low_min'],
            'medium_min' => ['required', 'numeric', 'gte:low_max'],
            'medium_max' => ['required', 'numeric', 'gte:medium_min'],
            'high_min' => ['required', 'numeric', 'gte:medium_max'],
            'high_max' => ['required', 'numeric', 'gte:high_min'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'description' => ['nullable', 'string'],
        ], [
            'code.required' => 'Kode kriteria wajib diisi.',
            'code.unique' => 'Kode kriteria sudah digunakan.',
            'name.required' => 'Nama kriteria wajib diisi.',
            'source_column.required' => 'Sumber data wajib dipilih.',
            'weight.required' => 'Bobot wajib diisi.',
            'low_max.gte' => 'Batas akhir rendah harus lebih besar dari batas awal rendah.',
            'medium_min.gte' => 'Batas awal sedang harus setelah batas rendah.',
            'medium_max.gte' => 'Batas akhir sedang harus setelah batas awal sedang.',
            'high_min.gte' => 'Batas awal tinggi harus setelah batas sedang.',
            'high_max.gte' => 'Batas akhir tinggi harus setelah batas awal tinggi.',
        ]);
    }

    private function nextCode(): string
    {
        $lastCode = DB::table('criteria')
            ->where('code', 'like', 'C%')
            ->orderByDesc('id')
            ->value('code');

        if (! $lastCode) {
            return 'C1';
        }

        $number = (int) preg_replace('/[^0-9]/', '', $lastCode);

        return 'C' . ($number + 1);
    }

    private function sourceColumns(): array
    {
        return [
            'GMV Per Hour',
            'Attributed GMV',
            'Attributed items sold',
            'Attributed orders',
            'Views',
            'LIVE impressions',
            'Product clicks',
            'Product impressions',
            'New followers',
            'Likes',
            'Comments',
            'Shares',
            'Likes + Comments + Shares',
            'CTR',
            'LIVE CTR',
            'SKU order rate',
        ];
    }
}
