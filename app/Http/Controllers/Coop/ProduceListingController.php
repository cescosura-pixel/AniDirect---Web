<?php

namespace App\Http\Controllers\Coop;

use App\Http\Controllers\Controller;
use App\Models\ProduceListing;
use App\Services\ProduceListingService;
use App\Support\Receipt;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Cooperative produce inventory CRUD. Every route that points here is behind
 * auth + role:coop (see routes/web.php), and each cooperative can only see and
 * change its OWN listings. Validation and the ownership check stay here; the
 * lock / duplicate / history rules live in ProduceListingService.
 */
class ProduceListingController extends Controller
{
    public function __construct(
        protected ProduceListingService $listingService
    ) {}

    // READ
    public function index(Request $r)
    {
        $listings = $this->listingService->listingsFor($r->user());

        return view('coop.inventory', [
            'listings'   => $listings,
            'categories' => ProduceListing::CATEGORIES,
            'stats'      => $this->listingService->stats($listings),
        ]);
    }

    // CREATE
    public function store(Request $r)
    {
        $listing = $this->listingService->create($r->user(), $this->validated($r));

        return redirect()->route('coop.inventory')->with('receipt', Receipt::ok(
            'Produce added', "{$listing->name} is now in your inventory and visible to buyers.", $this->rows($listing)));
    }

    // UPDATE
    public function update(Request $r, ProduceListing $listing)
    {
        $this->authorizeOwner($r, $listing);

        if ($this->listingService->isLocked($listing)) {
            // Locked fields are disabled in the form (so not submitted); fill them from the record.
            $r->mergeIfMissing([
                'name'         => $listing->name,
                'category'     => $listing->category,
                'price_per_kg' => $listing->price_per_kg,
            ]);
        }

        $data = $this->validated($r);

        try {
            $this->listingService->update($listing, $data);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('coop.inventory')->with('receipt', Receipt::ok(
            'Listing updated', "{$listing->name} was updated.", $this->rows($listing->fresh())));
    }

    // DELETE
    public function destroy(Request $r, ProduceListing $listing)
    {
        $this->authorizeOwner($r, $listing);
        $name = $listing->name;

        try {
            $this->listingService->delete($listing);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('coop.inventory')->with('receipt', Receipt::ok(
            'Listing deleted', "{$name} was removed from your inventory.", [['Produce', $name]]));
    }

    private function rows(ProduceListing $l): array
    {
        return [
            ['Produce', $l->name],
            ['Category', $l->category],
            ['Stock', number_format($l->stock_kg) . ' kg'],
            ['Price', '₱' . number_format($l->price_per_kg, 2) . ' / kg'],
        ];
    }

    private function validated(Request $r): array
    {
        return $r->validate([
            'name'         => 'required|string|max:100',
            'category'     => ['required', Rule::in(ProduceListing::CATEGORIES)],
            'stock_kg'     => 'required|integer|min:0|max:100000000',
            'price_per_kg' => 'required|numeric|min:0.01|max:999999.99',
            'harvest_date' => 'nullable|date',
            'notes'        => 'nullable|string|max:500',
        ], [
            'price_per_kg.min'  => 'Price per kg must be at least ₱0.01.',
            'stock_kg.integer'  => 'Stock must be a whole number of kilograms.',
        ]);
    }

    private function authorizeOwner(Request $r, ProduceListing $listing): void
    {
        abort_unless($listing->user_id === $r->user()->id, 403, 'This listing belongs to another cooperative.');
    }
}
