<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpensePrivacyTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_requires_an_account(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_dashboard_renders_rem_jajan(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Catat jajanmu')
            ->assertSee('Pengeluaran hari ini')
            ->assertSee('Batas harian')
            ->assertSee('Desember')
            ->assertSee('Unduh CSV')
            ->assertSee('Rp50.000');
    }

    public function test_user_can_save_expenses_and_cannot_delete_another_users_expense(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = $owner->categories()->create(['name' => 'Makan']);
        $expense = $owner->expenses()->create([
            'category_id' => $category->id,
            'amount' => 12000,
            'note' => 'Sarapan',
            'spent_on' => now()->toDateString(),
        ]);

        $this->actingAs($otherUser)
            ->delete(route('expenses.destroy', $expense))
            ->assertNotFound();

        $this->assertDatabaseHas('expenses', ['id' => $expense->id, 'user_id' => $owner->id]);
    }

    public function test_dashboard_only_shows_the_signed_in_users_expenses(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();

        foreach ([
            [$user, 'MY-PRIVATE-ENTRY'],
            [$anotherUser, 'OTHER-PRIVATE-ENTRY'],
        ] as [$owner, $note]) {
            $category = $owner->categories()->create(['name' => 'Makan']);
            $owner->expenses()->create([
                'category_id' => $category->id,
                'amount' => 10000,
                'note' => $note,
                'spent_on' => now()->toDateString(),
            ]);
        }

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('MY-PRIVATE-ENTRY')
            ->assertDontSee('OTHER-PRIVATE-ENTRY');
    }

    public function test_csv_export_contains_only_the_signed_in_users_expenses(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $ownCategory = $user->categories()->create(['name' => 'Kopi']);
        $otherCategory = $anotherUser->categories()->create(['name' => 'Belanja']);

        $user->expenses()->create([
            'category_id' => $ownCategory->id,
            'amount' => 15000,
            'note' => '=HYPERLINK("https://example.test")',
            'spent_on' => '2026-12-13',
        ]);
        $anotherUser->expenses()->create([
            'category_id' => $otherCategory->id,
            'amount' => 90000,
            'note' => 'OTHER-PRIVATE-ENTRY',
            'spent_on' => '2026-12-13',
        ]);

        $response = $this->actingAs($user)
            ->get(route('expenses.export'))
            ->assertOk()
            ->assertDownload('rem-jajan-pengeluaran-'.now()->format('Ymd').'.csv');

        $content = $response->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);
        $stream = fopen('php://temp', 'w+');
        fwrite($stream, substr($content, 3));
        rewind($stream);

        $this->assertSame(
            ['Tanggal', 'Kategori', 'Nominal (Rp)', 'Keterangan', 'Waktu dicatat'],
            fgetcsv($stream, null, ',', '"', '')
        );
        $expenseRow = fgetcsv($stream, null, ',', '"', '');
        $this->assertSame(
            ['2026-12-13', 'Kopi', '15000', '\'=HYPERLINK("https://example.test")'],
            array_slice($expenseRow, 0, 4)
        );
        $this->assertNotEmpty($expenseRow[4]);
        $this->assertFalse(fgetcsv($stream, null, ',', '"', ''));
        fclose($stream);
    }

    public function test_csv_export_requires_an_account(): void
    {
        $this->get(route('expenses.export'))
            ->assertRedirect(route('login'));
    }

    public function test_expense_over_the_daily_limit_needs_confirmation(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->create(['name' => 'Jajan']);
        Setting::create(['user_id' => $user->id, 'daily_limit' => 50000]);

        $this->actingAs($user)
            ->from(route('dashboard'))
            ->post(route('expenses.store'), [
                'amount' => 60000,
                'category_id' => $category->id,
                'note' => 'Makan siang',
                'spent_on' => now()->toDateString(),
            ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('limit_warning.daily.new_total', 60000);

        $this->assertDatabaseCount('expenses', 0);

        $this->post(route('expenses.store'), [
            'amount' => 60000,
            'category_id' => $category->id,
            'note' => 'Makan siang',
            'spent_on' => now()->toDateString(),
            'confirmed' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('expenses', [
            'user_id' => $user->id,
            'category_id' => $category->id,
            'amount' => 60000,
        ]);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Lewat Rp10.000 dari batas harian');
    }

    public function test_expense_category_must_belong_to_the_signed_in_user(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $category = $anotherUser->categories()->create(['name' => 'Pribadi']);

        $this->actingAs($user)
            ->post(route('expenses.store'), [
                'amount' => 10000,
                'category_id' => $category->id,
                'spent_on' => now()->toDateString(),
            ])
            ->assertSessionHasErrors('category_id');

        $this->assertDatabaseCount('expenses', 0);
    }
}
