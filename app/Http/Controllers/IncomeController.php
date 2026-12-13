<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class IncomeController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'income_type' => ['required', 'in:fixed,extra'],
            'source' => ['required', 'string', 'max:80'],
            'amount' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'note' => ['nullable', 'string', 'max:80'],
            'received_on' => ['required', 'date_format:Y-m-d'],
        ]);

        $request->user()->incomes()->create($validated);

        return redirect()
            ->route('dashboard', ['tab' => 'income'])
            ->with('status', 'Pemasukan berhasil dicatat.');
    }

    public function destroy(Request $request, int $income): RedirectResponse
    {
        $request->user()->incomes()->findOrFail($income)->delete();

        return redirect()
            ->route('dashboard', ['tab' => 'income'])
            ->with('status', 'Catatan pemasukan berhasil dihapus.');
    }
}
