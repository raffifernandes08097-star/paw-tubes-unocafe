<?php

namespace Tests\Feature;

use App\Models\{Branch, Expense, Ingredient, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_edit_dan_hapus_pengeluaran_menyesuaikan_stok(): void
    {
        $branch = Branch::create(['name' => 'Uji']);
        $user = User::factory()->create(['role' => 'staff', 'branch_id' => $branch->id]);
        $bahan = Ingredient::create(['name' => 'Susu', 'unit' => 'ml', 'stock' => 100, 'minimum_stock' => 0]);
        $data = ['title' => 'Restock', 'amount' => 5000, 'expense_date' => '2026-12-28', 'ingredient_id' => $bahan->id, 'restock_qty' => 50];

        $this->actingAs($user)->post('/expenses', $data);
        $expense = Expense::first();
        $this->assertEquals(150, $bahan->fresh()->stock);
        $this->get("/expenses/{$expense->id}/edit")->assertOk();
        $this->get('/expenses')->assertOk();

        $this->put("/expenses/{$expense->id}", ['restock_qty' => 20] + $data)->assertRedirect('/expenses');
        $this->assertEquals(120, $bahan->fresh()->stock);

        $bahan->update(['stock' => 5]);
        $this->delete("/expenses/{$expense->id}")->assertSessionHasErrors('restock_qty');
        $this->assertEquals(5, $bahan->fresh()->stock);
        $this->assertDatabaseCount('expenses', 1);

        $bahan->update(['stock' => 120]);
        $this->delete("/expenses/{$expense->id}")->assertRedirect('/expenses');
        $this->assertEquals(100, $bahan->fresh()->stock);
        $this->assertDatabaseCount('expenses', 0);
    }
}
