<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\ProduceListing;
use App\Services\MarketplaceService;
use App\Support\Receipt;
use DomainException;
use Illuminate\Http\Request;
use RuntimeException;

/**
 * Buyer marketplace + requisition (cart). The cart lives in the session as
 * [listing_id => kg]; the controller loads/stores it, and MarketplaceService
 * does the work (stock checks, live prices, atomic order placement).
 */
class MarketplaceController extends Controller
{
    private const CART = 'requisition';

    public function __construct(
        protected MarketplaceService $marketplaceService
    ) {}

    public function index(Request $r)
    {
        ['lines' => $lines, 'notices' => $notices] = $this->resolveCart($r);

        return view('buyer.marketplace', [
            'listings' => $this->marketplaceService->availableListings(),
            'lines'    => $lines,
            'cart'     => $lines->pluck('qty', 'listing.id')->all(),
            'total'    => $this->marketplaceService->total($lines),
            'notices'  => $notices,
            'minDate'  => now()->addDay()->toDateString(),
        ]);
    }

    public function add(Request $r, ProduceListing $listing)
    {
        $d = $r->validate(['quantity_kg' => 'required|integer|min:1|max:100000000'], [
            'quantity_kg.required' => 'Enter how many kg you need.',
            'quantity_kg.integer'  => 'Quantity must be a whole number of kg.',
            'quantity_kg.min'      => 'Quantity must be at least 1 kg.',
        ]);

        try {
            $cart = $this->marketplaceService->addToCart(
                $r->session()->get(self::CART, []), $listing, (int) $d['quantity_kg']
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        $r->session()->put(self::CART, $cart);

        return back()->with('success', number_format($d['quantity_kg']) . " kg of {$listing->name} added to your requisition.");
    }

    public function update(Request $r)
    {
        $this->syncQuantities($r);
        ['notices' => $notices] = $this->resolveCart($r);

        if ($notices) {
            return back()->with('error', implode(' ', $notices));
        }

        return back()->with('success', 'Requisition updated.');
    }

    public function remove(Request $r, ProduceListing $listing)
    {
        $r->session()->put(self::CART, $this->marketplaceService->removeFromCart(
            $r->session()->get(self::CART, []), $listing
        ));

        return back()->with('success', "{$listing->name} removed from your requisition.");
    }

    public function clear(Request $r)
    {
        $r->session()->forget(self::CART);
        return back()->with('success', 'Requisition cleared.');
    }

    public function checkout(Request $r)
    {
        $r->validate([
            'delivery_date' => 'required|date|after:today',
            'notes'         => 'nullable|string|max:500',
        ], [
            'delivery_date.required' => 'Choose a delivery date.',
            'delivery_date.after'    => 'Delivery date must be tomorrow or later.',
        ]);

        $this->syncQuantities($r);
        ['lines' => $lines, 'notices' => $notices] = $this->resolveCart($r);

        if ($lines->isEmpty()) {
            return back()->with('error', 'Your requisition is empty. Add produce before placing an order.');
        }
        if ($notices) {
            // Stock/price changed since the buyer last looked: make them review it first.
            return back()->withInput()->with('error', 'Please review your requisition before ordering: ' . implode(' ', $notices));
        }

        try {
            $orders = $this->marketplaceService->placeOrders(
                $r->user(), $lines, $r->input('delivery_date'), $r->input('notes')
            );
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $r->session()->forget(self::CART);

        $count = $orders->count();
        $rows = $orders->map(fn ($o) => [$o->reference . ' · ' . ($o->coop->organization ?? $o->coop->name), '₱' . number_format($o->total, 2)])->all();
        $rows[] = ['Total', '₱' . number_format($orders->sum('total'), 2)];
        $rows[] = ['Delivery date', \Illuminate\Support\Carbon::parse($r->input('delivery_date'))->format('d M Y')];

        return redirect()->route('buyer.orders')->with('receipt', Receipt::ok(
            $count === 1 ? 'Order placed' : "{$count} orders placed",
            $count === 1 ? 'The cooperative will review it shortly. Stock is reserved for you in the meantime.'
                         : 'One order was created for each cooperative. Each cooperative will review its own order.',
            $rows,
        ));
    }

    /** Copy edited quantities from the form into the session cart (0 / blank removes the line). */
    private function syncQuantities(Request $r): void
    {
        if (! is_array($r->input('qty'))) {
            return;
        }
        $r->session()->put(self::CART, $this->marketplaceService->cartFromQuantities($r->input('qty')));
    }

    /**
     * Resolve the session cart against live data and save the corrected cart back.
     *
     * @return array{lines: \Illuminate\Support\Collection, notices: array<int,string>, cart: array}
     */
    private function resolveCart(Request $r): array
    {
        $cart = $r->session()->get(self::CART, []);
        $resolved = $this->marketplaceService->resolveCart($cart);

        if ($resolved['cart'] !== $cart) {
            $r->session()->put(self::CART, $resolved['cart']);
        }

        return $resolved;
    }
}