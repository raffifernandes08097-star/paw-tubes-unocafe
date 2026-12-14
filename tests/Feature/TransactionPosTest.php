<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionPosTest extends TestCase
{
    use RefreshDatabase;

    private function staff(): User
    {
        return User::factory()->create(['role' => 'staff']);
    }

    private function menu(int $quota = 5, float $price = 10000): Menu
    {
        $cat = Category::firstOrCreate(['name' => 'Es Krim'], ['description' => 'x']);

        return Menu::create([
            'category_id' => $cat->id,
            'name' => 'Vanilla Cone',
            'price' => $price,
            'is_available' => true,
            'daily_quota' => $quota,
        ]);
    }

    public function test_guest_dialihkan_ke_login(): void
    {
        $this->get('/transactions')->assertRedirect('/login');
    }

    public function test_halaman_kasir_riwayat_dan_nota_tampil(): void
    {
        $user = $this->staff();
        $menu = $this->menu();

        $this->actingAs($user)->get('/transactions/create')->assertOk()->assertSee('Vanilla Cone');
        $this->actingAs($user)->get('/transactions')->assertOk();

        $this->actingAs($user)->post('/transactions', [
            'payment_method' => 'cash', 'paid_amount' => 20000,
            'items' => [['menu_id' => $menu->id, 'quantity' => 1]],
        ]);
        $trx = Transaction::first();
        $this->actingAs($user)->get("/transactions/{$trx->id}")->assertOk()->assertSee($trx->invoice_code);
        $this->actingAs($user)->get("/transactions/{$trx->id}/edit")->assertOk();
        $this->actingAs($user)->get('/transactions?search=INV&status=dibuat&payment_method=cash')->assertOk();
    }

    public function test_simpan_transaksi_potong_kuota_dan_hitung_kembalian(): void
    {
        $user = $this->staff();
        $menu = $this->menu(5, 10000);

        $this->actingAs($user)->post('/transactions', [
            'customer_name' => 'Meja 01',
            'payment_method' => 'cash',
            'paid_amount' => 50000,
            'items' => [['menu_id' => $menu->id, 'quantity' => 3]],
        ])->assertRedirect();

        $trx = Transaction::with('details')->first();
        $this->assertSame('30000.00', $trx->total_amount);
        $this->assertSame('20000.00', $trx->change_amount);
        $this->assertCount(1, $trx->details);
        $this->assertSame(2, $menu->fresh()->daily_quota);
        $this->assertMatchesRegularExpression('/^INV-\d{8}-0001$/', $trx->invoice_code);
    }

    public function test_menolak_pembayaran_kurang_dan_melebihi_kuota(): void
    {
        $user = $this->staff();
        $menu = $this->menu(2, 10000);

        $this->actingAs($user)->post('/transactions', [
            'payment_method' => 'cash', 'paid_amount' => 5000,
            'items' => [['menu_id' => $menu->id, 'quantity' => 1]],
        ])->assertSessionHasErrors('paid_amount');

        $this->actingAs($user)->post('/transactions', [
            'payment_method' => 'cash', 'paid_amount' => 999999,
            'items' => [['menu_id' => $menu->id, 'quantity' => 3]],
        ])->assertSessionHasErrors('items.0.quantity');

        $this->assertSame(0, Transaction::count());
        $this->assertSame(2, $menu->fresh()->daily_quota);
    }

    public function test_kuota_habis_menandai_menu_tidak_tersedia_dan_batal_memulihkan(): void
    {
        $user = $this->staff();
        $menu = $this->menu(2, 10000);

        $this->actingAs($user)->post('/transactions', [
            'payment_method' => 'qris', 'paid_amount' => 0,
            'items' => [['menu_id' => $menu->id, 'quantity' => 2]],
        ]);
        $trx = Transaction::first();
        $this->assertSame('20000.00', $trx->paid_amount); // QRIS dibayar pas
        $this->assertFalse($menu->fresh()->is_available);

        $this->actingAs($user)->delete("/transactions/{$trx->id}")->assertRedirect('/transactions');
        $this->assertSame(0, Transaction::count());
        $this->assertSame(2, $menu->fresh()->daily_quota);
        $this->assertTrue($menu->fresh()->is_available);
    }

    public function test_update_status_hanya_maju_dan_selesai_terkunci(): void
    {
        $user = $this->staff();
        $menu = $this->menu();
        $this->actingAs($user)->post('/transactions', [
            'payment_method' => 'cash', 'paid_amount' => 10000,
            'items' => [['menu_id' => $menu->id, 'quantity' => 1]],
        ]);
        $trx = Transaction::first();
        $payload = ['payment_method' => 'cash', 'paid_amount' => 10000, 'notes' => 'tanpa topping'];

        $this->actingAs($user)->put("/transactions/{$trx->id}", $payload + ['status' => 'menunggu'])
            ->assertSessionHasErrors('status');

        $this->actingAs($user)->put("/transactions/{$trx->id}", $payload + ['status' => 'selesai'])
            ->assertRedirect('/transactions');
        $this->assertSame('selesai', $trx->fresh()->status);
        $this->assertSame('tanpa topping', $trx->fresh()->notes);

        $this->actingAs($user)->delete("/transactions/{$trx->id}");
        $this->assertSame(1, Transaction::count());
    }

    public function test_api_get_200_dan_404_json(): void
    {
        $user = $this->staff();
        $menu = $this->menu();
        $this->actingAs($user)->post('/transactions', [
            'payment_method' => 'cash', 'paid_amount' => 10000,
            'items' => [['menu_id' => $menu->id, 'quantity' => 1]],
        ]);
        $trx = Transaction::first();

        $this->getJson('/api/transactions')->assertOk()
            ->assertJsonPath('status', 'success')->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.details.0.menu.name', 'Vanilla Cone');
        $this->getJson("/api/transactions/{$trx->id}")->assertOk()->assertJsonPath('status', 'success');
        $this->getJson('/api/transactions/9999')->assertStatus(404)->assertJsonPath('status', 'error');
    }
}
