<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\ProduceListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * End-to-end checks for every money/stock transaction in AniDirect:
 * place order, accept, reject, cancel, receive, inventory and account changes.
 */
class TransactionFlowTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Safety net: RefreshDatabase wipes the database. Never let that happen to a real one
     * (e.g. when bootstrap/cache/config.php is cached and overrides phpunit.xml).
     */
    protected function beforeRefreshingDatabase(): void
    {
        $conn = config('database.default');
        if (config("database.connections.$conn.driver") !== 'sqlite' || config("database.connections.$conn.database") !== ':memory:') {
            throw new \RuntimeException('Refusing to run: tests must use the in-memory sqlite database. Run `php artisan config:clear` first.');
        }
    }

    private function user(string $role, string $email): User
    {
        $u = new User(['name' => ucfirst($role), 'organization' => "$role org", 'email' => $email, 'password' => 'Password123!']);
        $u->role = $role;
        $u->save();

        return $u;
    }

    private function listing(User $coop, string $name = 'Carrots', int $stock = 1000, float $price = 50): ProduceListing
    {
        $l = new ProduceListing(['name' => $name, 'category' => 'Root Crops', 'stock_kg' => $stock, 'price_per_kg' => $price]);
        $l->user_id = $coop->id;
        $l->save();

        return $l;
    }

    /** Buyer puts $kg of $listing in the cart and checks out. */
    private function placeOrder(User $buyer, ProduceListing $listing, int $kg = 100)
    {
        $this->actingAs($buyer)->post(route('buyer.cart.add', $listing), ['quantity_kg' => $kg])->assertSessionHas('success');

        return $this->actingAs($buyer)->post(route('buyer.cart.checkout'), [
            'delivery_date' => now()->addDays(3)->toDateString(),
            'notes'         => 'Gate 2',
        ]);
    }

    public function test_checkout_creates_pending_order_reserves_stock_and_records_event(): void
    {
        $coop = $this->user('coop', 'c@t.test');
        $buyer = $this->user('buyer', 'b@t.test');
        $l = $this->listing($coop);

        $this->placeOrder($buyer, $l, 100)->assertRedirect(route('buyer.orders'))->assertSessionHas('receipt');

        $o = Order::firstOrFail();
        $this->assertSame('pending', $o->status);
        $this->assertSame('5000.00', (string) $o->total);
        $this->assertSame(900, $l->fresh()->stock_kg);
        $this->assertSame(['placed'], $o->events()->pluck('type')->all());
    }

    public function test_accept_then_receive_completes_order(): void
    {
        $coop = $this->user('coop', 'c@t.test');
        $buyer = $this->user('buyer', 'b@t.test');
        $this->placeOrder($buyer, $this->listing($coop));
        $o = Order::firstOrFail();

        $this->actingAs($coop)->post(route('coop.orders.accept', $o))->assertSessionHas('receipt');
        $this->assertSame('accepted', $o->fresh()->status);

        $this->actingAs($buyer)->post(route('buyer.orders.receive', $o))->assertSessionHas('receipt');
        $this->assertSame('completed', $o->fresh()->status);
        $this->assertSame(['placed', 'accepted', 'completed'], $o->events()->orderBy('id')->pluck('type')->all());
    }

    public function test_reject_and_cancel_return_stock(): void
    {
        $coop = $this->user('coop', 'c@t.test');
        $buyer = $this->user('buyer', 'b@t.test');
        $l = $this->listing($coop);

        $this->placeOrder($buyer, $l, 100);
        $this->actingAs($coop)->post(route('coop.orders.reject', Order::firstOrFail()));
        $this->assertSame(1000, $l->fresh()->stock_kg);
        $this->assertSame('rejected', Order::firstOrFail()->status);

        $this->placeOrder($buyer, $l, 200);
        $second = Order::latest('id')->firstOrFail();
        $this->actingAs($buyer)->post(route('buyer.orders.cancel', $second));
        $this->assertSame(1000, $l->fresh()->stock_kg);
        $this->assertSame('cancelled', $second->fresh()->status);
        $this->assertSame(['placed', 'cancelled'], $second->events()->orderBy('id')->pluck('type')->all());
    }

    public function test_invalid_transitions_are_refused_and_not_logged(): void
    {
        $coop = $this->user('coop', 'c@t.test');
        $buyer = $this->user('buyer', 'b@t.test');
        $l = $this->listing($coop);
        $this->placeOrder($buyer, $l);
        $o = Order::firstOrFail();

        $this->actingAs($buyer)->post(route('buyer.orders.receive', $o))->assertSessionHas('error'); // not accepted yet
        $this->actingAs($coop)->post(route('coop.orders.accept', $o));
        $this->actingAs($coop)->post(route('coop.orders.accept', $o))->assertSessionHas('error');     // double click
        $this->actingAs($buyer)->post(route('buyer.orders.cancel', $o))->assertSessionHas('error');   // too late to cancel

        $this->assertSame('accepted', $o->fresh()->status);
        $this->assertSame(900, $l->fresh()->stock_kg);
        $this->assertSame(['placed', 'accepted'], $o->events()->orderBy('id')->pluck('type')->all());
    }

    public function test_only_the_right_party_can_act_on_an_order(): void
    {
        $coop = $this->user('coop', 'c@t.test');
        $other = $this->user('coop', 'c2@t.test');
        $buyer = $this->user('buyer', 'b@t.test');
        $buyer2 = $this->user('buyer', 'b2@t.test');
        $this->placeOrder($buyer, $this->listing($coop));
        $o = Order::firstOrFail();

        $this->actingAs($other)->post(route('coop.orders.accept', $o))->assertForbidden();
        $this->actingAs($buyer2)->post(route('buyer.orders.cancel', $o))->assertForbidden();
        $this->actingAs($buyer)->post(route('coop.orders.accept', $o))->assertForbidden(); // role middleware
        $this->assertSame('pending', $o->fresh()->status);
    }

    public function test_checkout_cannot_oversell_and_rolls_back(): void
    {
        $coop = $this->user('coop', 'c@t.test');
        $buyer = $this->user('buyer', 'b@t.test');
        $l = $this->listing($coop, stock: 50);

        $this->actingAs($buyer)->post(route('buyer.cart.add', $l), ['quantity_kg' => 80])->assertSessionHas('error');
        $this->assertSame(0, Order::count());
        $this->assertSame(50, $l->fresh()->stock_kg);
    }

    public function test_checkout_splits_one_order_per_cooperative(): void
    {
        $c1 = $this->user('coop', 'c1@t.test');
        $c2 = $this->user('coop', 'c2@t.test');
        $buyer = $this->user('buyer', 'b@t.test');
        $a = $this->listing($c1, 'Carrots');
        $b = $this->listing($c2, 'Corn', 500, 20);

        $this->actingAs($buyer)->post(route('buyer.cart.add', $a), ['quantity_kg' => 10]);
        $this->actingAs($buyer)->post(route('buyer.cart.add', $b), ['quantity_kg' => 10]);
        $this->actingAs($buyer)->post(route('buyer.cart.checkout'), ['delivery_date' => now()->addDay()->toDateString()])
            ->assertSessionHas('receipt');

        $this->assertSame(2, Order::count());
        $this->assertSame(2, \App\Models\OrderEvent::where('type', 'placed')->count());
    }

    public function test_checkout_validation_rejects_past_date_and_empty_cart(): void
    {
        $buyer = $this->user('buyer', 'b@t.test');
        $this->actingAs($buyer)->post(route('buyer.cart.checkout'), ['delivery_date' => now()->toDateString()])
            ->assertSessionHasErrors('delivery_date');
        $this->actingAs($buyer)->post(route('buyer.cart.checkout'), ['delivery_date' => now()->addDay()->toDateString()])
            ->assertSessionHas('error');
        $this->assertSame(0, Order::count());
    }

    public function test_inventory_create_update_delete_and_history_lock(): void
    {
        $coop = $this->user('coop', 'c@t.test');
        $buyer = $this->user('buyer', 'b@t.test');

        $this->actingAs($coop)->post(route('coop.inventory.store'), [
            'name' => 'Tomato', 'category' => 'Vegetables', 'stock_kg' => 300, 'price_per_kg' => 40,
        ])->assertRedirect(route('coop.inventory'))->assertSessionHas('receipt');
        $l = ProduceListing::firstOrFail();

        $this->actingAs($coop)->patch(route('coop.inventory.update', $l), [
            'name' => 'Tomato', 'category' => 'Vegetables', 'stock_kg' => 400, 'price_per_kg' => 45,
        ])->assertSessionHas('receipt');
        $this->assertSame(400, $l->fresh()->stock_kg);

        $this->placeOrder($buyer, $l, 10);
        // active order locks the price
        $this->actingAs($coop)->patch(route('coop.inventory.update', $l), [
            'name' => 'Tomato', 'category' => 'Vegetables', 'stock_kg' => 400, 'price_per_kg' => 99,
        ])->assertSessionHas('error');
        // order history blocks delete
        $this->actingAs($coop)->delete(route('coop.inventory.destroy', $l))->assertSessionHas('error');
        $this->assertNotNull($l->fresh());

        $free = $this->listing($coop, 'Eggplant');
        $this->actingAs($coop)->delete(route('coop.inventory.destroy', $free))->assertSessionHas('receipt');
        $this->assertNull(ProduceListing::find($free->id));
    }

    public function test_admin_account_transactions(): void
    {
        $admin = $this->user('admin', 'a@t.test');

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'New', 'email' => 'new@t.test', 'password' => 'Password123!', 'role' => 'buyer',
        ])->assertSessionHas('receipt');
        $new = User::where('email', 'new@t.test')->firstOrFail();

        $this->actingAs($admin)->patch(route('admin.users.role', $new), ['role' => 'coop'])->assertSessionHas('receipt');
        $this->assertSame('coop', $new->fresh()->role);

        $this->actingAs($admin)->patch(route('admin.users.role', $admin), ['role' => 'buyer'])->assertSessionHas('error');
        $this->actingAs($admin)->delete(route('admin.users.destroy', $new))->assertSessionHas('receipt');
        $this->assertNull(User::where('email', 'new@t.test')->first());
    }

    public function test_receipt_and_confirm_modal_render_on_pages(): void
    {
        $coop = $this->user('coop', 'c@t.test');
        $buyer = $this->user('buyer', 'b@t.test');
        $this->placeOrder($buyer, $this->listing($coop));

        $this->actingAs($coop)->get(route('coop.orders'))->assertOk()
            ->assertSee('id="confirmModal"', false)->assertSee('data-confirm-title', false)->assertSee('History');

        $this->actingAs($buyer)->withSession(['receipt' => ['tone' => 'ok', 'title' => 'Order placed', 'message' => 'Done', 'rows' => [['Reference', 'ORD-1']]]])
            ->get(route('buyer.orders'))->assertOk()->assertSee('id="receiptModal"', false)->assertSee('ORD-1');
    }
}
