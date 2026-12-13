<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MonthlyBudgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_set_a_monthly_budget(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('settings.monthly-limit.update'), ['monthly_limit' => 2000000])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('status', 'Anggaran bulanan berhasil diperbarui.');

        $this->assertDatabaseHas('settings', [
            'user_id' => $user->id,
            'monthly_limit' => 2000000,
        ]);

        $this->put(route('settings.monthly-limit.update'), ['monthly_limit' => 0])
            ->assertSessionHasErrors('monthly_limit');
    }

    public function test_user_can_update_the_daily_limit_for_an_existing_setting(): void
    {
        $user = User::factory()->create();
        Setting::create([
            'user_id' => $user->id,
            'daily_limit' => 50000,
        ]);

        $this->actingAs($user)
            ->put(route('settings.daily-limit.update'), ['daily_limit' => 65000])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('status', 'Batas harian berhasil diperbarui.');

        $this->assertDatabaseHas('settings', [
            'user_id' => $user->id,
            'daily_limit' => 65000,
        ]);
    }

    public function test_dashboard_shows_negative_monthly_budget_and_net_balance(): void
    {
        $user = User::factory()->create();
        $today = now()->toDateString();
        Setting::create([
            'user_id' => $user->id,
            'daily_limit' => 50000,
            'monthly_limit' => 100000,
        ]);
        $category = $user->categories()->create(['name' => 'Makan']);
        $user->expenses()->create([
            'category_id' => $category->id,
            'amount' => 120000,
            'spent_on' => $today,
        ]);
        $user->incomes()->create([
            'income_type' => 'fixed',
            'source' => 'Gaji',
            'amount' => 80000,
            'received_on' => $today,
        ]);

        $response = $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Melebihi anggaran')
            ->assertSee('-Rp20.000')
            ->assertSee('-Rp40.000');

        $response->assertViewHas('monthBudgetRemaining', -20000);
        $response->assertViewHas('monthNet', -40000);
    }

    public function test_crossing_both_limits_warns_and_allows_expense_after_confirmation(): void
    {
        $user = User::factory()->create();
        $today = now()->toDateString();
        Setting::create([
            'user_id' => $user->id,
            'daily_limit' => 50000,
            'monthly_limit' => 100000,
        ]);
        $category = $user->categories()->create(['name' => 'Jajan']);
        $user->expenses()->create([
            'category_id' => $category->id,
            'amount' => 45000,
            'spent_on' => $today,
        ]);
        $user->expenses()->create([
            'category_id' => $category->id,
            'amount' => 50000,
            'spent_on' => now()->startOfMonth()->addDays(2)->toDateString(),
        ]);

        $this->actingAs($user)
            ->from(route('dashboard'))
            ->post(route('expenses.store'), [
                'amount' => 10000,
                'category_id' => $category->id,
                'spent_on' => $today,
            ])
            ->assertSessionHas('limit_warning.daily.new_total', 55000)
            ->assertSessionHas('limit_warning.monthly.new_total', 105000);

        $this->assertDatabaseCount('expenses', 2);

        $this->post(route('expenses.store'), [
            'amount' => 10000,
            'category_id' => $category->id,
            'spent_on' => $today,
            'confirmed' => '1',
        ])->assertRedirect();

        $this->assertDatabaseCount('expenses', 3);
    }
}
