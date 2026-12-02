<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProduceListing;
use App\Models\User;

/** Dashboards, ledger and sales analytics: everything is computed from real orders. */
class DashboardService
{
    public function coopDashboard(User $user): array
    {
        $id = $user->id;
        $orders = Order::with(['items', 'buyer:id,name,organization'])->where('coop_id', $id);

        $listings = ProduceListing::where('user_id', $id)->get();
        $monthStart = now()->startOfMonth();
        $confirmed = (clone $orders)->whereIn('status', Order::CONFIRMED);

        return [
            'stock'      => $listings->sum('stock_kg'),
            'lots'       => $listings->count(),
            'low'        => $listings->filter(fn ($l) => $l->isLowStock())->count(),
            'pending'    => (clone $orders)->where('status', Order::PENDING)->count(),
            'monthRev'   => (clone $confirmed)->where('created_at', '>=', $monthStart)->sum('total'),
            'chart'      => $this->monthly(Order::where('coop_id', $id)->whereIn('status', Order::CONFIRMED)),
            'recent'     => (clone $orders)->latest('id')->take(5)->get(),
            'deliveries' => (clone $orders)->where('status', Order::ACCEPTED)->orderBy('delivery_date')->take(5)->get(),
        ];
    }

    public function buyerDashboard(User $user): array
    {
        $orders = Order::with(['items', 'coop:id,name,organization'])->where('buyer_id', $user->id);

        $active = (clone $orders)->whereIn('status', Order::ACTIVE)->get();

        return [
            'committed'   => (clone $orders)->whereIn('status', Order::CONFIRMED)->sum('total'),
            'activeCount' => $active->count(),
            'awaiting'    => $active->where('status', Order::PENDING)->count(),
            'week'        => (clone $orders)->where('status', Order::ACCEPTED)
                                ->whereBetween('delivery_date', [today(), today()->addDays(7)])->get(),
            'toReceive'   => (clone $orders)->where('status', Order::ACCEPTED)->count(),
            'recent'      => (clone $orders)->latest('id')->take(5)->get(),
            'deliveries'  => (clone $orders)->where('status', Order::ACCEPTED)->orderBy('delivery_date')->take(5)->get(),
        ];
    }

    public function buyerLedger(User $user): array
    {
        $orders = Order::with(['items', 'coop:id,name,organization'])
            ->where('buyer_id', $user->id)->latest('id')->get();

        return [
            'orders'    => $orders,
            'pending'   => $orders->where('status', Order::PENDING)->sum('total'),
            'obligated' => $orders->where('status', Order::ACCEPTED)->sum('total'),
            'disbursed' => $orders->where('status', Order::COMPLETED)->sum('total'),
        ];
    }

    public function coopSales(User $user): array
    {
        $id = $user->id;
        $confirmed = Order::with('items')->where('coop_id', $id)->whereIn('status', Order::CONFIRMED)->get();

        $kg      = $confirmed->sum(fn ($o) => $o->totalKg());
        $revenue = $confirmed->sum('total');

        $byCommodity = OrderItem::query()
            ->whereHas('order', fn ($q) => $q->where('coop_id', $id)->whereIn('status', Order::CONFIRMED))
            ->selectRaw('name, SUM(quantity_kg) as kg, SUM(subtotal) as revenue')
            ->groupBy('name')->orderByDesc('revenue')->get();

        return [
            'kg'          => $kg,
            'revenue'     => $revenue,
            'avg'         => $kg > 0 ? $revenue / $kg : 0,
            'receivable'  => $confirmed->where('status', Order::ACCEPTED)->sum('total'),
            'receivableN' => $confirmed->where('status', Order::ACCEPTED)->count(),
            'lots'        => $byCommodity->count(),
            'byCommodity' => $byCommodity,
            'chart'       => $this->monthly(Order::where('coop_id', $id)->whereIn('status', Order::CONFIRMED)),
        ];
    }

    /** Last 6 months of revenue (₱ thousands) for the bar chart. */
    private function monthly($query): array
    {
        $labels = $values = [];
        $orders = $query->where('created_at', '>=', now()->subMonths(5)->startOfMonth())->get(['total', 'created_at']);

        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $labels[] = $m->format('M');
            $values[] = round($orders->filter(fn ($o) => $o->created_at->isSameMonth($m))->sum('total') / 1000, 1);
        }

        return ['labels' => $labels, 'values' => $values];
    }
}
