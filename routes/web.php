<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\SettingController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/expenses/export', [ExpenseController::class, 'export'])->name('expenses.export');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::post('/incomes', [IncomeController::class, 'store'])->name('incomes.store');
    Route::put('/settings/monthly-limit', [SettingController::class, 'updateMonthlyLimit'])
        ->name('settings.monthly-limit.update');
    Route::delete('/incomes/{income}', [IncomeController::class, 'destroy'])
        ->whereNumber('income')
        ->name('incomes.destroy');
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])
        ->whereNumber('expense')
        ->name('expenses.destroy');
    Route::put('/settings/daily-limit', [SettingController::class, 'update'])->name('settings.daily-limit.update');
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
