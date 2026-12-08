<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderEvent;
use App\Models\ProduceListing;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Order list + status changes, shared by coop and buyer.
 *
 * Allowed transitions (anything else is refused, so double-clicks, stale pages
 * and two people acting at once can't corrupt an order):
 *   pending  -> accepted   (coop)      pending -> rejected  (coop)
 *   pending  -> cancelled  (buyer)     accepted -> completed (buyer, "received")
 * Rejecting/cancelling gives the reserved kg back to the listing's stock.
 */
class OrderService
{
    /** Orders belonging to the user (as cooperative or as buyer, depending on role). */
    public function listFor(User $user): Collection
    {
        $col = $user->role === 'coop' ? 'coop_id' : 'buyer_id';

        return Order::with(['items', 'buyer:id,name,organization', 'coop:id,name,organization', 'events.actor:id,name,organization'])
            ->where($col, $user->id)
            ->latest('id')
            ->get();
    }

    /** @return bool false when the order was no longer in a state that allows this action */
    public function accept(Order $order, ?User $actor = null): bool
    {
        return $this->transition($order, [Order::PENDING], Order::ACCEPTED, false, $actor);
    }

    public function reject(Order $order, ?User $actor = null): bool
    {
        return $this->transition($order, [Order::PENDING], Order::REJECTED, true, $actor);
    }

    public function cancel(Order $order, ?User $actor = null): bool
    {
        return $this->transition($order, [Order::PENDING], Order::CANCELLED, true, $actor);
    }

    public function receive(Order $order, ?User $actor = null): bool
    {
        return $this->transition($order, [Order::ACCEPTED], Order::COMPLETED, false, $actor);
    }

    private function transition(Order $order, array $from, string $to, bool $restock, ?User $actor = null): bool
    {
        return DB::transaction(function () use ($order, $from, $to, $restock, $actor) {
            $current = Order::where('id', $order->id)->lockForUpdate()->first();
            if (! $current || ! in_array($current->status, $from, true)) {
                return false;
            }

            $previousStatus = $current->status;

            // Conditional update = only one request can win the transition.
            $n = Order::where('id', $current->id)
                ->whereIn('status', $from)
                ->update(['status' => $to, 'updated_at' => now()]);

            if (! $n) {
                return false;
            }

            if ($restock) {
                foreach ($current->items as $item) {
                    if ($item->produce_listing_id) {
                        ProduceListing::where('id', $item->produce_listing_id)
                            ->increment('stock_kg', $item->quantity_kg);
                    }
                }
            }

            // Record the step in the same DB transaction, so the history can never disagree with the status.
            OrderEvent::forceCreate([
                'order_id'    => $current->id,
                'user_id'     => $actor?->id,
                'type'        => $to,
                'from_status' => $previousStatus,
                'to_status'   => $to,
                'amount'      => $current->total,
            ]);

            $order->refresh();

            return true;
        });
    }
}