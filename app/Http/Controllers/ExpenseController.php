<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExpenseController extends Controller
{
    public function export(Request $request): StreamedResponse
    {
        $rows = DB::table('expenses')
            ->join('categories', function ($join) {
                $join->on('categories.id', '=', 'expenses.category_id')
                    ->on('categories.user_id', '=', 'expenses.user_id');
            })
            ->where('expenses.user_id', $request->user()->id)
            ->orderByDesc('expenses.spent_on')
            ->orderByDesc('expenses.id')
            ->select([
                'expenses.spent_on',
                'categories.name as category',
                'expenses.amount',
                'expenses.note',
                'expenses.created_at',
            ])
            ->cursor();

        return response()->streamDownload(function () use ($rows): void {
            $output = fopen('php://output', 'wb');

            if ($output === false) {
                throw new RuntimeException('Tidak dapat membuka aliran unduhan CSV.');
            }

            $bom = "\xEF\xBB\xBF";

            if (fwrite($output, $bom) !== strlen($bom)) {
                throw new RuntimeException('Tidak dapat menulis penanda UTF-8 ke CSV.');
            }

            $this->writeCsvRow($output, ['Tanggal', 'Kategori', 'Nominal (Rp)', 'Keterangan', 'Waktu dicatat']);

            foreach ($rows as $row) {
                $this->writeCsvRow($output, [
                    Carbon::parse($row->spent_on)->toDateString(),
                    $this->spreadsheetSafeText($row->category),
                    (int) $row->amount,
                    $this->spreadsheetSafeText($row->note ?? ''),
                    $row->created_at,
                ]);
            }

            fclose($output);
        }, 'rem-jajan-pengeluaran-'.now()->format('Ymd').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('user_id', $user->id),
            ],
            'note' => ['nullable', 'string', 'max:80'],
            'spent_on' => ['required', 'date_format:Y-m-d'],
            'confirmed' => ['nullable', 'boolean'],
        ]);

        $setting = $user->setting()->firstOrCreate([], ['daily_limit' => 50000]);
        $dailyLimit = $setting->daily_limit;
        $currentTotal = $user->expenses()
            ->whereDate('spent_on', $validated['spent_on'])
            ->sum('amount');
        $newTotal = $currentTotal + $validated['amount'];
        $spentOn = Carbon::parse($validated['spent_on']);
        $warnings = [];

        if (empty($validated['confirmed'])) {
            if ($currentTotal <= $dailyLimit && $newTotal > $dailyLimit) {
                $warnings['daily'] = [
                    'new_total' => $newTotal,
                    'limit' => $dailyLimit,
                    'date' => $spentOn->locale('id')->translatedFormat('l, d F Y'),
                ];
            }

            if ($setting->monthly_limit !== null) {
                $currentMonthTotal = $user->expenses()
                    ->whereYear('spent_on', $spentOn->year)
                    ->whereMonth('spent_on', $spentOn->month)
                    ->sum('amount');
                $newMonthTotal = $currentMonthTotal + $validated['amount'];

                if ($currentMonthTotal <= $setting->monthly_limit && $newMonthTotal > $setting->monthly_limit) {
                    $warnings['monthly'] = [
                        'new_total' => $newMonthTotal,
                        'limit' => $setting->monthly_limit,
                        'month' => $spentOn->locale('id')->translatedFormat('F Y'),
                    ];
                }
            }
        }

        if ($warnings !== []) {
            return back()
                ->withInput()
                ->with('limit_warning', $warnings);
        }

        $user->expenses()->create([
            'category_id' => $validated['category_id'],
            'amount' => $validated['amount'],
            'note' => $validated['note'] ?? null,
            'spent_on' => $validated['spent_on'],
        ]);

        return redirect()
            ->route('dashboard', ['date' => $validated['spent_on']])
            ->with('status', 'Pengeluaran berhasil dicatat.');
    }

    public function destroy(Request $request, int $expense): RedirectResponse
    {
        $user = $request->user();
        $record = $user->expenses()->findOrFail($expense);
        $spentOn = $record->spent_on->toDateString();
        $record->delete();

        return redirect()
            ->route('dashboard', ['date' => $spentOn])
            ->with('status', 'Catatan pengeluaran berhasil dihapus.');
    }

    /**
     * @param  resource  $output
     * @param  array<int, string|int>  $row
     */
    private function writeCsvRow($output, array $row): void
    {
        if (fputcsv($output, $row, ',', '"', '', "\r\n") === false) {
            throw new RuntimeException('Tidak dapat menulis baris data CSV.');
        }
    }

    private function spreadsheetSafeText(string $value): string
    {
        return preg_match('/^[\s\p{Z}]*[=+\-@]/u', $value) === 1
            ? "'".$value
            : $value;
    }
}
