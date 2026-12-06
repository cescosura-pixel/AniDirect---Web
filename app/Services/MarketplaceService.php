<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderEvent;
use App\Models\ProduceListing;
use App\Models\User;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Buyer marketplace + requisition (cart) operations.
 *
 * The cart is a plain array [listing_id => kg]. This service never touches the
 * session or the request: the controller loads the cart, passes it in, and stores
 * what comes back. Prices and stock are ALWAYS re-read from the database, and stock
 * is re-checked atomically when the order is placed.
 */
class MarketplaceService
{
    /** Listings that are in stock, for the marketplace page. */
    public function availableListings()
    {
        return ProduceListing::with('owner:id,name,organization')
            ->where('stock_kg', '>', 0)
            ->orderBy('name')
            ->get();
    }

    /**
     * Add kg of a listing to the cart.
     *
     * @return array<int,int> the updated cart
     * @throws DomainException when out of stock or more than available (user-facing message)
     */
    public function addToCart(array $cart, ProduceListing $listing, int $qty): array
    {
        if ($listing->stock_kg < 1) {
            throw new DomainException("{$listing->name} is out of stock.");
        }

        $want = ($cart[$listing->id] ?? 0) + $qty;

        if ($want > $listing->stock_kg) {
            throw new DomainException("Only " . number_format($listing->stock_kg) . " kg of {$listing->name} is available"
                . (isset($cart[$listing->id]) ? ' (you already have ' . number_format($cart[$listing->id]) . ' kg in your requisition).' : '.'));
        }

        $cart[$listing->id] = $want;

        return $cart;
    }

    public function removeFromCart(array $cart, ProduceListing $listing): array
    {
        unset($cart[$listing->id]);

        return $cart;
    }

    /** Turn edited form quantities into a cart (0 / blank / invalid ids are dropped). */
    public function cartFromQuantities(array $input): array
    {
        $cart = [];
        foreach ($input as $id => $qty) {
            $qty = (int) $qty;
            if ($qty > 0 && ctype_digit((string) $id)) {
                $cart[(int) $id] = $qty;
            }
        }

        return $cart;
    }

    /**
     * Resolve the cart against live data. Drops unavailable items, clamps to stock,
     * and returns human-readable notices for anything that changed.
     *
     * @return array{lines: Collection, notices: array<int,string>, cart: array<int,int>}
     */
    public function resolveCart(array $cart): array
    {
        if (! $cart) {
            return ['lines' => collect(), 'notices' => [], 'cart' => $cart];
        }

        $listings = ProduceListing::with('owner:id,name,organization')->whereIn('id', array_keys($cart))->get()->keyBy('id');
        $lines = collect();
        $notices = [];
        $fixed = [];

        foreach ($cart as $id => $qty) {
            $l = $listings->get($id);
            if (! $l || $l->stock_kg < 1) {
                $notices[] = ($l ? $l->name : 'An item') . ' is no longer available and was removed.';
                continue;
            }
            if ($qty > $l->stock_kg) {
                $notices[] = "{$l->name} was reduced to the " . number_format($l->stock_kg) . ' kg now available.';
                $qty = $l->stock_kg;
            }
            $fixed[$id] = $qty;
            $lines->push(['listing' => $l, 'qty' => (int) $qty]);
        }

        return ['lines' => $lines->values(), 'notices' => $notices, 'cart' => $fixed];
    }

    public function total(Collection $lines): float
    {
        return $lines->sum(fn ($l) => $l['qty'] * (float) $l['listing']->price_per_kg);
    }

    /**
     * Place the order(s): one order per cooperative, all-or-nothing.
     *
     * @return Collection<int, Order> the orders created (one per cooperative)
     * @throws RuntimeException when stock ran out in the meantime (user-facing message)
     */
    public function placeOrders(User $buyer, Collection $lines, string $deliveryDate, ?string $notes): Collection
    {
        return DB::transaction(function () use ($buyer, $lines, $deliveryDate, $notes) {
            $orders = collect();

            foreach ($lines->groupBy(fn ($l) => $l['listing']->user_id) as $coopId => $group) {
                $order = new Order();
                $order->buyer_id      = $buyer->id;
                $order->coop_id       = $coopId;
                $order->status        = Order::PENDING;
                $order->total         = 0;
                $order->delivery_date = $deliveryDate;
                $order->notes         = $notes;
                $order->save();
                $order->reference = 'ORD-' . now()->format('Y') . '-' . str_pad((string) $order->id, 4, '0', STR_PAD_LEFT);

                $total = 0;
                foreach ($group as $line) {
                    $l = $line['listing'];

                    // Atomic: only succeeds if enough stock is STILL there.
                    $ok = ProduceListing::where('id', $l->id)
                        ->where('stock_kg', '>=', $line['qty'])
                        ->decrement('stock_kg', $line['qty']);

                    if (! $ok) {
                        throw new RuntimeException("Someone just ordered {$l->name} and there isn't enough left. Review your requisition and try again.");
                    }

                    $sub = round($line['qty'] * (float) $l->price_per_kg, 2);
                    $total += $sub;

                    $order->items()->forceCreate([
                        'order_id'           => $order->id,
                        'produce_listing_id' => $l->id,
                        'name'               => $l->name,
                        'category'           => $l->category,
                        'quantity_kg'        => $line['qty'],
                        'price_per_kg'       => $l->price_per_kg,
                        'subtotal'           => $sub,
                    ]);
                }

                $order->total = $total;
                $order->save();

                OrderEvent::forceCreate([
                    'order_id'    => $order->id,
                    'user_id'     => $buyer->id,
                    'type'        => 'placed',
                    'from_status' => null,
                    'to_status'   => Order::PENDING,
                    'amount'      => $total,
                ]);

                $orders->push($order->load('coop:id,name,organization'));
            }

            return $orders;
        });
    }
}
