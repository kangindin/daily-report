<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'daily_limit' => ['required', 'integer', 'min:1', 'max:2147483647'],
        ]);

        $request->user()->setting()->updateOrCreate(
            [],
            ['daily_limit' => $validated['daily_limit']]
        );

        return redirect()
            ->route('dashboard')
            ->with('status', 'Batas harian berhasil diperbarui.');
    }

    public function updateMonthlyLimit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'monthly_limit' => ['required', 'integer', 'min:1', 'max:2147483647'],
        ]);

        $request->user()->setting()->updateOrCreate(
            [],
            ['monthly_limit' => $validated['monthly_limit']]
        );

        return redirect()
            ->route('dashboard')
            ->with('status', 'Anggaran bulanan berhasil diperbarui.');
    }
}
