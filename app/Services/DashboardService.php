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
        $orders = Order::with(['items', 'buyer:id,name,organization'])
            ->where('coop_id', $id)
            ->latest('id')
            ->get();

        $listings = ProduceListing::where('user_id', $id)->get();
        $monthStart = now()->startOfMonth();
        $confirmed = $orders->whereIn('status', Order::CONFIRMED);

        return [
            'stock'      => $listings->sum('stock_kg'),
            'lots'       => $listings->count(),
            'low'        => $listings->filter(fn ($l) => $l->isLowStock())->count(),
            'pending'    => $orders->where('status', Order::PENDING)->count(),
            'monthRev'   => $confirmed->filter(fn ($o) => $o->created_at >= $monthStart)->sum('total'),
            'chart'      => $this->monthlyFromCollection($confirmed),
            'recent'     => $orders->take(5)->values(),
            'deliveries' => $orders->where('status', Order::ACCEPTED)->sortBy('delivery_date')->take(5)->values(),
        ];
    }

    public function buyerDashboard(User $user): array
    {
        $orders = Order::with(['items', 'coop:id,name,organization'])
            ->where('buyer_id', $user->id)
            ->latest('id')
            ->get();

        $active = $orders->whereIn('status', Order::ACTIVE);
        $accepted = $orders->where('status', Order::ACCEPTED);
        $weekEnd = today()->addDays(7);

        return [
            'committed'   => $orders->whereIn('status', Order::CONFIRMED)->sum('total'),
            'activeCount' => $active->count(),
            'awaiting'    => $active->where('status', Order::PENDING)->count(),
            'week'        => $accepted->filter(
                fn ($o) => $o->delivery_date && $o->delivery_date->toDateString() >= today()->toDateString()
                    && $o->delivery_date->toDateString() <= $weekEnd->toDateString()
            )->values(),
            'toReceive'   => $accepted->count(),
            'recent'      => $orders->take(5)->values(),
            'deliveries'  => $accepted->sortBy('delivery_date')->take(5)->values(),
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
            'chart'       => $this->monthlyFromCollection($confirmed),
        ];
    }

    /** Last 6 months of revenue (₱ thousands) for the bar chart. */
    private function monthlyFromCollection($confirmedOrders): array
    {
        $labels = $values = [];
        $cutoff = now()->subMonths(5)->startOfMonth();
        $recent = $confirmedOrders->filter(fn ($o) => $o->created_at >= $cutoff);

        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $labels[] = $m->format('M');
            $values[] = round($recent->filter(fn ($o) => $o->created_at->isSameMonth($m))->sum('total') / 1000, 1);
        }

        return ['labels' => $labels, 'values' => $values];
    }
}