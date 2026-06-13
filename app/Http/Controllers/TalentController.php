<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class TalentController extends Controller
{
    public function index(Request $request): View
    {
        $tableExists = Schema::hasTable('talents');
        $columns = $tableExists ? Schema::getColumnListing('talents') : [];
        $talents = collect();
        $search = trim((string) $request->query('search', ''));
        $perPage = (int) $request->query('per_page', 5);
        $allowedPerPage = [5, 10, 20, 50, 100];
        $perPage = in_array($perPage, $allowedPerPage, true) ? $perPage : 5;
        $allowedSorts = ['kode_talent', 'nama_talent', 'jenis_kelamin', 'tanggal_join', 'no_hp', 'status', 'keterangan'];
        $sort = (string) $request->query('sort', 'created_at');
        $sort = in_array($sort, $allowedSorts, true) ? $sort : 'created_at';
        $direction = strtolower((string) $request->query('direction', 'desc'));
        $direction = in_array($direction, ['asc', 'desc'], true) ? $direction : 'desc';

        if ($tableExists) {
            $query = DB::table('talents');

            if ($search !== '') {
                $query->where(function ($query) use ($search) {
                    $query
                        ->where('kode_talent', 'like', "%{$search}%")
                        ->orWhere('nama_talent', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%");
                });
            }

            $orderColumn = in_array($sort, $columns, true)
                ? $sort
                : $this->existingColumn($columns, ['created_at', 'id']);

            if ($orderColumn) {
                $query->orderBy($orderColumn, $direction);
            }

            $talents = $query
                ->paginate($perPage)
                ->withQueryString();
        }

        return view('talents.index', [
            'tableExists' => $tableExists,
            'columns' => $columns,
            'talents' => $talents,
            'nextCode' => $this->nextTalentCode(),
            'search' => $search,
            'perPage' => $perPage,
            'allowedPerPage' => $allowedPerPage,
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedTalent($request);

        DB::table('talents')->insert([
            'kode_talent' => $this->nextTalentCode(),
            'platform' => 'TikTok Live',
            ...$validated,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('talents.index')
            ->with('success', 'Data talent berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $this->validatedTalent($request);

        DB::table('talents')
            ->where('id', $id)
            ->update([
                ...$validated,
                'platform' => 'TikTok Live',
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('talents.index')
            ->with('success', 'Data talent berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        DB::table('talents')->where('id', $id)->delete();

        return redirect()
            ->route('talents.index')
            ->with('success', 'Data talent berhasil dihapus.');
    }

    private function validatedTalent(Request $request): array
    {
        return $request->validate([
            'nama_talent' => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
            'tanggal_join' => ['nullable', 'date'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'status' => ['required', 'in:aktif,tidak aktif'],
            'keterangan' => ['nullable', 'string'],
        ], [
            'nama_talent.required' => 'Nama talent wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
        ]);
    }

    private function nextTalentCode(): string
    {
        if (! Schema::hasTable('talents')) {
            return 'TLN001';
        }

        $lastCode = DB::table('talents')
            ->where('kode_talent', 'like', 'TLN%')
            ->orderByDesc('id')
            ->value('kode_talent');

        if (! $lastCode) {
            return 'TLN001';
        }

        $number = (int) preg_replace('/[^0-9]/', '', $lastCode);

        return 'TLN' . str_pad((string) ($number + 1), 3, '0', STR_PAD_LEFT);
    }

    private function existingColumn(array $columns, array $candidates): ?string
    {
        foreach ($candidates as $candidate) {
            if (in_array($candidate, $columns, true)) {
                return $candidate;
            }
        }

        return null;
    }
}
