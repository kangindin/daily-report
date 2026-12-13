<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    private const DEFAULT_CATEGORIES = [
        'Sarapan',
        'Makan',
        'Kopi',
        'Jajan',
        'Belanja',
        'Transport',
        'Lainnya',
    ];

    public function __invoke(Request $request)
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $user = $request->user();
        $setting = $user->setting()->firstOrCreate([], ['daily_limit' => 50000]);

        foreach (self::DEFAULT_CATEGORIES as $name) {
            $user->categories()->firstOrCreate(['name' => $name]);
        }

        $today = Carbon::today()->locale(app()->getLocale());
        $selectedDate = $validated['date'] ?? $today->toDateString();
        $selectedExpenses = $user->expenses()
            ->with('category')
            ->whereDate('spent_on', $selectedDate)
            ->latest('created_at')
            ->get();
        $todayTotal = $user->expenses()->whereDate('spent_on', $today)->sum('amount');

        $monthExpenses = $user->expenses()
            ->with('category')
            ->whereYear('spent_on', $today->year)
            ->whereMonth('spent_on', $today->month)
            ->get();
        $dailyTotals = $user->expenses()
            ->selectRaw('spent_on, SUM(amount) as total, COUNT(*) as transactions')
            ->whereBetween('spent_on', [$today->copy()->subDays(6)->toDateString(), $today->toDateString()])
            ->groupBy('spent_on')
            ->get()
            ->keyBy(fn ($row) => Carbon::parse($row->spent_on)->toDateString());

        $weeklyReport = collect(range(6, 0))->map(function (int $daysAgo) use ($today, $dailyTotals) {
            $date = $today->copy()->subDays($daysAgo);
            $day = $dailyTotals->get($date->toDateString());

            return [
                'date' => $date,
                'total' => (int) ($day->total ?? 0),
            ];
        });

        $categoryReport = $monthExpenses
            ->groupBy(fn ($expense) => $expense->category->name)
            ->map(fn ($expenses, $name) => [
                'name' => $name,
                'total' => $expenses->sum('amount'),
                'count' => $expenses->count(),
            ])
            ->sortByDesc('total')
            ->values();

        $dailyReport = $monthExpenses
            ->groupBy(fn ($expense) => $expense->spent_on->toDateString())
            ->map(fn ($expenses, $date) => [
                'date' => Carbon::parse($date)->locale(app()->getLocale()),
                'total' => $expenses->sum('amount'),
                'count' => $expenses->count(),
            ])
            ->sortByDesc(fn ($day) => $day['date']->getTimestamp())
            ->values();

        $monthTotal = $monthExpenses->sum('amount');
        $recordedDays = $dailyReport->count();
        $monthIncomes = $user->incomes()
            ->whereYear('received_on', $today->year)
            ->whereMonth('received_on', $today->month);
        $monthIncomeTotal = (clone $monthIncomes)->sum('amount');
        $monthIncomeCount = (clone $monthIncomes)->count();
        $monthFixedIncomeTotal = (clone $monthIncomes)->where('income_type', 'fixed')->sum('amount');
        $monthExtraIncomeTotal = (clone $monthIncomes)->where('income_type', 'extra')->sum('amount');
        $incomeEntries = $user->incomes()
            ->orderByDesc('received_on')
            ->orderByDesc('id')
            ->get();

        return view('dashboard', [
            'dailyLimit' => $setting->daily_limit,
            'monthlyLimit' => $setting->monthly_limit,
            'todayTotal' => $todayTotal,
            'selectedDate' => $selectedDate,
            'selectedExpenses' => $selectedExpenses,
            'categories' => $user->categories()->orderBy('name')->get(),
            'weeklyReport' => $weeklyReport,
            'categoryReport' => $categoryReport,
            'dailyReport' => $dailyReport,
            'monthTotal' => $monthTotal,
            'monthCount' => $monthExpenses->count(),
            'monthAverage' => $recordedDays ? (int) round($monthTotal / $recordedDays) : 0,
            'incomeEntries' => $incomeEntries,
            'monthIncomeCount' => $monthIncomeCount,
            'monthIncomeTotal' => $monthIncomeTotal,
            'monthFixedIncomeTotal' => $monthFixedIncomeTotal,
            'monthExtraIncomeTotal' => $monthExtraIncomeTotal,
            'monthNet' => $monthIncomeTotal - $monthTotal,
            'monthBudgetRemaining' => $setting->monthly_limit !== null
                ? $setting->monthly_limit - $monthTotal
                : null,
            'monthBudgetUsagePercent' => $setting->monthly_limit
                ? ($monthTotal / $setting->monthly_limit) * 100
                : 0,
            'monthLabel' => $today->locale('id')->translatedFormat('F Y'),
        ]);
    }
}
