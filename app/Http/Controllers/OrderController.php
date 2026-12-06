<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use App\Support\Receipt;
use Illuminate\Http\Request;

/**
 * Order list + status changes, shared by coop and buyer (routes are role-guarded).
 * Ownership checks (403) stay here; the transition rules live in OrderService.
 */
class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    public function index(Request $r)
    {
        $role = $r->user()->role;

        return view("$role.orders", ['orders' => $this->orderService->listFor($r->user())]);
    }

    public function accept(Request $r, Order $order)
    {
        abort_unless($order->coop_id === $r->user()->id, 403);

        return $this->respond($order, $this->orderService->accept($order, $r->user()), 'Order accepted',
            "{$order->reference} accepted. The buyer has been notified of the delivery date.");
    }

    public function reject(Request $r, Order $order)
    {
        abort_unless($order->coop_id === $r->user()->id, 403);

        return $this->respond($order, $this->orderService->reject($order, $r->user()), 'Order rejected',
            "{$order->reference} rejected. Stock has been returned to your inventory.");
    }

    public function cancel(Request $r, Order $order)
    {
        abort_unless($order->buyer_id === $r->user()->id, 403);

        return $this->respond($order, $this->orderService->cancel($order, $r->user()), 'Order cancelled',
            "{$order->reference} cancelled. The reserved stock was released back to the cooperative.");
    }

    public function receive(Request $r, Order $order)
    {
        abort_unless($order->buyer_id === $r->user()->id, 403);

        return $this->respond($order, $this->orderService->receive($order, $r->user()), 'Delivery received',
            "{$order->reference} marked as received. The order is now complete.");
    }

    private function respond(Order $order, bool $changed, string $title, string $message)
    {
        $fresh = $order->fresh(['items']);

        if (! $changed) {
            return back()->with('error', "{$order->reference} is already {$fresh->label()}, so that action isn't available any more.");
        }

        return back()->with('receipt', Receipt::ok($title, $message, [
            ['Reference', $fresh->reference],
            ['Status', $fresh->label()],
            ['Items', $fresh->summary()],
            ['Amount', '₱' . number_format($fresh->total, 2)],
            ['Delivery date', $fresh->delivery_date->format('d M Y')],
        ]));
    }
}
