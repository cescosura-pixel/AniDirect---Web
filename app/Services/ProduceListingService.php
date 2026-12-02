<?php

namespace App\Services;

use App\Models\Order;
use App\Models\ProduceListing;
use App\Models\User;
use DomainException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

/**
 * Cooperative produce inventory operations.
 *
 *  - A listing with PENDING/ACCEPTED orders is "locked": name, category and price
 *    cannot change (buyers ordered at that price). Stock/notes/harvest still can.
 *  - A listing with any order history cannot be deleted.
 *  - Duplicate listing names (same category) are refused.
 */
class ProduceListingService
{
    /** All listings of one cooperative, with order-history counts. */
    public function listingsFor(User $owner): Collection
    {
        return ProduceListing::where('user_id', $owner->id)
            ->withCount([
                'orderItems as history_count',
                'orderItems as active_count' => fn ($q) => $q->whereHas('order', fn ($o) => $o->whereIn('status', Order::ACTIVE)),
            ])
            ->orderBy('name')
            ->get();
    }

    /** Summary figures shown at the top of the inventory page. */
    public function stats(Collection $listings): array
    {
        return [
            'lots'        => $listings->count(),
            'commodities' => $listings->pluck('name')->unique()->count(),
            'stock'       => $listings->sum('stock_kg'),
            'low'         => $listings->filter(fn ($l) => $l->isLowStock())->count(),
            'avg_price'   => $listings->avg('price_per_kg') ?? 0,
        ];
    }

    /**
     * @throws ValidationException when the owner already has the same name in that category
     */
    public function create(User $owner, array $data): ProduceListing
    {
        if ($this->isDuplicate($owner->id, $data['name'], $data['category'])) {
            throw ValidationException::withMessages([
                'name' => "You already have a “{$data['name']}” listing in {$data['category']}. Edit that listing instead of adding a duplicate.",
            ]);
        }

        $listing = new ProduceListing($data);
        $listing->user_id = $owner->id; // set explicitly (not mass-assigned)
        $listing->save();

        return $listing;
    }

    /** True when active orders exist, which locks name, category and price. */
    public function isLocked(ProduceListing $listing): bool
    {
        return $listing->orderItems()
            ->whereHas('order', fn ($o) => $o->whereIn('status', Order::ACTIVE))
            ->exists();
    }

    /**
     * @throws DomainException     when locked fields are being changed (user-facing message)
     * @throws ValidationException when the new name duplicates another listing
     */
    public function update(ProduceListing $listing, array $data): ProduceListing
    {
        if ($this->isLocked($listing) && (
            $data['name'] !== $listing->name
            || $data['category'] !== $listing->category
            || round((float) $data['price_per_kg'], 2) !== round((float) $listing->price_per_kg, 2)
        )) {
            throw new DomainException("“{$listing->name}” has active orders, so its name, category and price are locked. Complete or cancel those orders first. You can still update stock, harvest date and notes.");
        }

        if ($this->isDuplicate($listing->user_id, $data['name'], $data['category'], $listing->id)) {
            throw ValidationException::withMessages([
                'name' => "You already have a “{$data['name']}” listing in {$data['category']}.",
            ]);
        }

        $listing->update($data);

        return $listing;
    }

    /**
     * @throws DomainException when the listing has order history (user-facing message)
     */
    public function delete(ProduceListing $listing): void
    {
        if ($listing->orderItems()->exists()) {
            throw new DomainException("“{$listing->name}” has order history and can't be deleted. Set its stock to 0 to remove it from the marketplace instead.");
        }

        $listing->delete();
    }

    private function isDuplicate(int $ownerId, string $name, string $category, ?int $ignoreId = null): bool
    {
        return ProduceListing::where('user_id', $ownerId)
            ->where('category', $category)
            ->whereRaw('LOWER(name) = ?', [mb_strtolower(trim($name))])
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();
    }
}
