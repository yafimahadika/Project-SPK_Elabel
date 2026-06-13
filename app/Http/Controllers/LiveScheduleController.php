<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LiveScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $dateFrom = trim((string) $request->query('date_from', ''));
        $dateTo = trim((string) $request->query('date_to', ''));
        $allowedPerPage = [5, 10, 20, 50, 100];
        $perPage = (int) $request->query('per_page', 5);
        $perPage = in_array($perPage, $allowedPerPage, true) ? $perPage : 5;
        $allowedSorts = ['kode_jadwal', 'tanggal_live', 'hari', 'nama_talent', 'jam_mulai'];
        $sort = (string) $request->query('sort', 'tanggal_live');
        $sort = in_array($sort, $allowedSorts, true) ? $sort : 'tanggal_live';
        $direction = strtolower((string) $request->query('direction', 'desc'));
        $direction = in_array($direction, ['asc', 'desc'], true) ? $direction : 'desc';

        $query = DB::table('live_schedules')
            ->join('talents', 'live_schedules.talent_id', '=', 'talents.id')
            ->select('live_schedules.*', 'talents.nama_talent');

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query
                    ->where('live_schedules.kode_jadwal', 'like', "%{$search}%")
                    ->orWhere('live_schedules.hari', 'like', "%{$search}%")
                    ->orWhere('talents.nama_talent', 'like', "%{$search}%");
            });
        }

        if ($dateFrom !== '') {
            $query->whereDate('live_schedules.tanggal_live', '>=', $dateFrom);
        }

        if ($dateTo !== '') {
            $query->whereDate('live_schedules.tanggal_live', '<=', $dateTo);
        }

        $sortColumn = $sort === 'nama_talent' ? 'talents.nama_talent' : "live_schedules.{$sort}";
        $schedules = $query
            ->orderBy($sortColumn, $direction)
            ->paginate($perPage)
            ->withQueryString();

        $talents = DB::table('talents')
            ->where('status', 'aktif')
            ->orderBy('nama_talent')
            ->get();

        return view('live-schedules.index', [
            'schedules' => $schedules,
            'talents' => $talents,
            'nextCode' => $this->nextScheduleCode(),
            'search' => $search,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'perPage' => $perPage,
            'allowedPerPage' => $allowedPerPage,
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedSchedule($request);
        $date = Carbon::parse($validated['tanggal_live']);

        DB::table('live_schedules')->insert([
            'kode_jadwal' => $this->nextScheduleCode(),
            'hari' => $this->dayName($date),
            ...$validated,
            'status' => 'terjadwal',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('jadwal-live.index')->with('success', 'Jadwal live berhasil ditambahkan.');
    }

    public function storeWeek(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date_from' => ['required', 'date'],
            'date_to' => ['required', 'date', 'after_or_equal:date_from'],
            'schedules' => ['required', 'array'],
            'schedules.*.tanggal_live' => ['required', 'date'],
            'schedules.*.talent_id' => ['nullable', 'exists:talents,id'],
            'schedules.*.jam_mulai' => ['nullable', 'date_format:H:i'],
            'schedules.*.jam_selesai' => ['nullable', 'date_format:H:i'],
            'schedules.*.sesi' => ['nullable', 'string', 'max:50'],
            'schedules.*.tema_produk' => ['nullable', 'string', 'max:150'],
            'schedules.*.keterangan' => ['nullable', 'string'],
        ], [
            'date_from.required' => 'Tanggal mulai wajib diisi.',
            'date_to.required' => 'Tanggal selesai wajib diisi.',
            'date_to.after_or_equal' => 'Tanggal selesai harus sama dengan atau setelah tanggal mulai.',
            'schedules.required' => 'Minimal isi satu jadwal dalam minggu tersebut.',
        ]);

        $saved = 0;

        DB::transaction(function () use ($validated, &$saved) {
            foreach ($validated['schedules'] as $item) {
                if (empty($item['talent_id'])) {
                    continue;
                }

                if (! empty($item['jam_mulai']) && ! empty($item['jam_selesai']) && $item['jam_selesai'] <= $item['jam_mulai']) {
                    throw ValidationException::withMessages([
                        'jam_selesai' => 'Jam selesai harus setelah jam mulai.',
                    ]);
                }

                $date = Carbon::parse($item['tanggal_live']);

                if ($date->isSaturday()) {
                    throw ValidationException::withMessages([
                        'tanggal_live' => 'Hari Sabtu adalah hari libur, jadwal live tidak dapat dibuat.',
                    ]);
                }

                $this->upsertScheduleForDate([
                    'tanggal_live' => $date->toDateString(),
                    'hari' => $this->dayName($date),
                    'talent_id' => $item['talent_id'],
                    'jam_mulai' => $item['jam_mulai'] ?? null,
                    'jam_selesai' => $item['jam_selesai'] ?? null,
                    'sesi' => $item['sesi'] ?? null,
                    'tema_produk' => $item['tema_produk'] ?? null,
                    'status' => 'terjadwal',
                    'keterangan' => $item['keterangan'] ?? null,
                ]);

                $saved++;
            }
        });

        if ($saved === 0) {
            return back()->withErrors(['schedules' => 'Pilih minimal satu talent untuk membuat jadwal mingguan.'])->withInput();
        }

        return redirect()->route('jadwal-live.index')->with('success', "Jadwal mingguan berhasil disimpan. Total {$saved} jadwal.");
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $this->validatedSchedule($request);
        $date = Carbon::parse($validated['tanggal_live']);

        DB::table('live_schedules')
            ->where('id', $id)
            ->update([
                'hari' => $this->dayName($date),
                ...$validated,
                'status' => 'terjadwal',
                'updated_at' => now(),
            ]);

        return redirect()->route('jadwal-live.index')->with('success', 'Jadwal live berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        DB::table('live_schedules')->where('id', $id)->delete();

        return redirect()->route('jadwal-live.index')->with('success', 'Jadwal live berhasil dihapus.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:live_schedules,id'],
        ], [
            'ids.required' => 'Pilih minimal satu jadwal untuk dihapus.',
            'ids.min' => 'Pilih minimal satu jadwal untuk dihapus.',
        ]);

        $deleted = DB::table('live_schedules')
            ->whereIn('id', $validated['ids'])
            ->delete();

        return redirect()
            ->route('jadwal-live.index')
            ->with('success', "{$deleted} jadwal live berhasil dihapus.");
    }

    private function validatedSchedule(Request $request): array
    {
        $validated = $request->validate([
            'tanggal_live' => ['required', 'date'],
            'talent_id' => ['required', 'exists:talents,id'],
            'jam_mulai' => ['nullable', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'date_format:H:i', 'after:jam_mulai'],
            'sesi' => ['nullable', 'string', 'max:50'],
            'tema_produk' => ['nullable', 'string', 'max:150'],
            'keterangan' => ['nullable', 'string'],
        ], [
            'tanggal_live.required' => 'Tanggal live wajib diisi.',
            'talent_id.required' => 'Talent wajib dipilih.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ]);

        if (Carbon::parse($validated['tanggal_live'])->isSaturday()) {
            throw ValidationException::withMessages([
                'tanggal_live' => 'Hari Sabtu adalah hari libur, jadwal live tidak dapat dibuat.',
            ]);
        }

        return $validated;
    }

    private function upsertScheduleForDate(array $data): void
    {
        $existingId = DB::table('live_schedules')
            ->whereDate('tanggal_live', $data['tanggal_live'])
            ->value('id');

        if ($existingId) {
            DB::table('live_schedules')
                ->where('id', $existingId)
                ->update([
                    ...$data,
                    'updated_at' => now(),
                ]);

            return;
        }

        DB::table('live_schedules')->insert([
            'kode_jadwal' => $this->nextScheduleCode(),
            ...$data,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function nextScheduleCode(): string
    {
        $lastCode = DB::table('live_schedules')
            ->where('kode_jadwal', 'like', 'JDW%')
            ->orderByDesc('id')
            ->value('kode_jadwal');

        if (! $lastCode) {
            return 'JDW001';
        }

        $number = (int) preg_replace('/[^0-9]/', '', $lastCode);

        return 'JDW' . str_pad((string) ($number + 1), 3, '0', STR_PAD_LEFT);
    }

    private function dayName(Carbon $date): string
    {
        return [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ][$date->format('l')];
    }
}
