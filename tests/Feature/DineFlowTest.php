<?php

namespace Tests\Feature;

use App\Models\DiningTable;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DineFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): User { return User::firstWhere('email', 'admin@demo.test'); }
    private function guest(): User { return User::firstWhere('email', 'user@demo.test'); }
    private function item(string $name): MenuItem { return MenuItem::firstWhere('name', $name); }

    public function test_public_pages(): void
    {
        $this->get('/')->assertOk()->assertSee('Ayam Bakar Taliwang');
        $this->get('/menu')->assertOk()->assertSee('Es Teh Serai')->assertSee('Habis hari ini');
    }

    public function test_roles_are_enforced(): void
    {
        $this->get('/keranjang')->assertRedirect('/login');
        $this->actingAs($this->guest())->get('/admin/kitchen')->assertForbidden();
        $this->actingAs($this->admin())->post('/keranjang/1')->assertForbidden();
        $this->actingAs($this->admin())->get('/admin')->assertOk()->assertSee('Keterisian per jam');
    }

    public function test_cart_checkout_uses_database_prices(): void
    {
        $sate = $this->item('Sate Kambing Muda');
        $teh = $this->item('Es Teh Serai');
        $this->actingAs($this->guest());
        $this->post("/keranjang/{$sate->id}");
        $this->post("/keranjang/{$sate->id}");
        $this->post("/keranjang/{$teh->id}");
        $this->patch("/keranjang/{$teh->id}", ['qty' => 3]);
        $sate->update(['price' => 70000]); // price change before checkout

        $this->post('/checkout', ['type' => 'pickup', 'payment_method' => 'qris'])->assertSessionHasErrors('pickup_time');
        $this->post('/checkout', ['type' => 'dine_in', 'payment_method' => 'qris'])->assertRedirect();

        $order = Order::latest('id')->first();
        $subtotal = 70000 * 2 + $teh->price * 3;
        $this->assertSame($subtotal, $order->subtotal);
        $this->assertSame($subtotal + (int) round($subtotal * 0.05), $order->total);
        $this->assertSame('received', $order->status);
        $this->assertSame([], session('cart', []));
    }

    public function test_unavailable_items_cannot_be_added(): void
    {
        $this->actingAs($this->guest())->post('/keranjang/'.$this->item('Es Cendol Durian')->id)->assertStatus(422);
        $this->post('/checkout', ['type' => 'dine_in', 'payment_method' => 'qris'])->assertRedirect('/menu');
    }

    public function test_reservation_picks_smallest_free_table_and_blocks_when_full(): void
    {
        $date = today()->addDays(10)->toDateString();
        $this->actingAs($this->guest());
        $this->post('/reservasi', ['date' => $date, 'time' => '12:00', 'party_size' => 3])->assertRedirect('/reservasi');
        $r = Reservation::latest('id')->first();
        $this->assertSame(4, $r->table->capacity);

        // Fill every table that seats 8.
        $this->post('/reservasi', ['date' => $date, 'time' => '19:00', 'party_size' => 8])->assertRedirect('/reservasi');
        $this->post('/reservasi', ['date' => $date, 'time' => '19:00', 'party_size' => 8])->assertSessionHasErrors('time');
        $this->post('/reservasi', ['date' => $date, 'time' => '19:00', 'party_size' => 12])->assertSessionHasErrors('party_size');
        $this->post('/reservasi', ['date' => today()->subDay()->toDateString(), 'time' => '19:00', 'party_size' => 2])->assertSessionHasErrors('date');
        $this->post('/reservasi', ['date' => $date, 'time' => '15:00', 'party_size' => 2])->assertSessionHasErrors('time');
    }

    public function test_guest_can_cancel_own_reservation_only(): void
    {
        $mine = $this->guest()->reservations()->where('status', 'confirmed')->first();
        $other = Reservation::where('user_id', '!=', $this->guest()->id)->where('status', 'confirmed')->first();

        $this->actingAs($this->guest())->post("/reservasi/{$other->code}/batal")->assertNotFound();
        $this->post("/reservasi/{$mine->code}/batal")->assertRedirect();
        $this->assertSame('cancelled', $mine->fresh()->status);
        // The freed table can be booked again.
        $this->assertNotNull(Reservation::findTable($mine->date->toDateString(), $mine->time, $mine->party_size));
    }

    public function test_guest_cannot_view_other_orders(): void
    {
        $other = Order::where('user_id', '!=', $this->guest()->id)->first();
        $this->actingAs($this->guest())->get("/pesanan/{$other->code}")->assertNotFound();
    }

    public function test_kitchen_advances_orders_in_sequence(): void
    {
        $order = Order::where('status', 'received')->first();
        $this->actingAs($this->admin());
        foreach (['cooking', 'ready', 'completed'] as $next) {
            $this->patch("/admin/kitchen/{$order->id}")->assertRedirect();
            $this->assertSame($next, $order->fresh()->status);
        }
        $this->patch("/admin/kitchen/{$order->id}")->assertStatus(422);
    }

    public function test_admin_menu_crud_and_toggle(): void
    {
        $this->actingAs($this->admin());
        $this->post('/admin/menu', ['name' => 'Soto Betawi', 'category' => 'Nope', 'description' => 'x', 'price' => 10])->assertSessionHasErrors(['category', 'price']);
        $this->post('/admin/menu', ['name' => 'Soto Betawi', 'category' => 'Hidangan utama', 'description' => 'Kuah santan susu.', 'price' => 45000, 'tags' => ['favorit'], 'is_available' => 1])->assertRedirect('/admin/menu');
        $soto = $this->item('Soto Betawi');
        $this->assertSame(['favorit'], $soto->tagList());
        $this->get('/menu')->assertSee('Soto Betawi');

        $this->patch("/admin/menu/{$soto->id}/toggle");
        $this->assertFalse($soto->fresh()->is_available);

        $this->patch('/admin/reservations/'.Reservation::first()->id, ['status' => 'no_show'])->assertRedirect();
        $this->assertSame('no_show', Reservation::first()->status);

        $this->delete("/admin/menu/{$soto->id}")->assertRedirect();
        $this->assertModelMissing($soto);
    }
}
