<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IncomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_income_routes_require_an_account(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));

        $this->post(route('incomes.store'), [])
            ->assertRedirect(route('login'));
    }

    public function test_user_can_record_fixed_and_extra_income_manually(): void
    {
        $user = User::factory()->create();

        foreach ([
            ['income_type' => 'fixed', 'source' => 'Gaji'],
            ['income_type' => 'extra', 'source' => 'Freelance'],
        ] as $income) {
            $this->actingAs($user)
                ->post(route('incomes.store'), [
                    ...$income,
                    'amount' => 1500000,
                    'received_on' => now()->toDateString(),
                ])
                ->assertRedirect(route('dashboard', ['tab' => 'income']));
        }

        $this->assertDatabaseCount('incomes', 2);
        $this->assertDatabaseHas('incomes', [
            'user_id' => $user->id,
            'income_type' => 'fixed',
            'source' => 'Gaji',
            'amount' => 1500000,
        ]);
        $this->assertDatabaseHas('incomes', [
            'user_id' => $user->id,
            'income_type' => 'extra',
            'source' => 'Freelance',
            'amount' => 1500000,
        ]);
    }

    public function test_income_form_validates_type_amount_and_received_date(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('dashboard', ['tab' => 'income']))
            ->post(route('incomes.store'), [
                'income_type' => 'recurring',
                'source' => '',
                'amount' => 0,
                'received_on' => 'not-a-date',
            ])
            ->assertSessionHasErrors(['income_type', 'source', 'amount', 'received_on']);

        $this->assertDatabaseCount('incomes', 0);
    }

    public function test_user_can_delete_only_their_own_income(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $income = $owner->incomes()->create([
            'income_type' => 'extra',
            'source' => 'Jualan',
            'amount' => 25000,
            'received_on' => now()->toDateString(),
        ]);

        $this->actingAs($otherUser)
            ->delete(route('incomes.destroy', $income))
            ->assertNotFound();

        $this->assertDatabaseHas('incomes', ['id' => $income->id, 'user_id' => $owner->id]);

        $this->actingAs($owner)
            ->delete(route('incomes.destroy', $income))
            ->assertRedirect(route('dashboard', ['tab' => 'income']));

        $this->assertDatabaseMissing('incomes', ['id' => $income->id]);
    }

    public function test_dashboard_shows_only_the_users_income_and_monthly_totals(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $today = now();
        $user->incomes()->createMany([
            [
                'income_type' => 'fixed',
                'source' => 'Gaji Saya',
                'amount' => 100000,
                'received_on' => $today->toDateString(),
            ],
            [
                'income_type' => 'extra',
                'source' => 'Sampingan Saya',
                'amount' => 30000,
                'received_on' => $today->toDateString(),
            ],
            [
                'income_type' => 'fixed',
                'source' => 'Gaji Bulan Lalu',
                'amount' => 900000,
                'received_on' => $today->copy()->subMonthNoOverflow()->toDateString(),
            ],
        ]);
        $otherUser->incomes()->create([
            'income_type' => 'fixed',
            'source' => 'PEMASUKAN-RAHASIA',
            'amount' => 500000,
            'received_on' => $today->toDateString(),
        ]);
        $category = $user->categories()->create(['name' => 'Makan']);
        $user->expenses()->create([
            'category_id' => $category->id,
            'amount' => 20000,
            'spent_on' => $today->toDateString(),
        ]);

        $response = $this->actingAs($user)
            ->get(route('dashboard', ['tab' => 'income']))
            ->assertOk()
            ->assertSee('Gaji Saya')
            ->assertSee('Sampingan Saya')
            ->assertSee('Gaji Bulan Lalu')
            ->assertDontSee('PEMASUKAN-RAHASIA');

        $response->assertViewHas('monthIncomeTotal', 130000);
        $response->assertViewHas('monthIncomeCount', 2);
        $response->assertViewHas('monthFixedIncomeTotal', 100000);
        $response->assertViewHas('monthExtraIncomeTotal', 30000);
        $response->assertViewHas('monthNet', 110000);
    }
}
