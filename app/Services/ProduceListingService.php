<?php

namespace App\Services;

use App\Models\ProduceListing;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class ProduceListingService
{
    public function forOwner(User $user): Collection
    {
        return ProduceListing::query()
            ->where('user_id', $user->id)
            ->orderBy('name')
            ->get();
    }

    public function statsForOwner(User $user): array
    {
        $items = $this->forOwner($user);

        return [
            'lots'        => $items->count(),
            'commodities' => $items->pluck('category')->unique()->count(),
            'stock'       => (int) $items->sum('stock_kg'),
            'low'         => $items->filter(fn (ProduceListing $l) => $l->isLowStock())->count(),
            'avg_price'   => (float) ($items->avg('price_per_kg') ?? 0),
        ];
    }

    public function create(User $user, array $data): ProduceListing
    {
        $this->ensureUniqueNameInCategory($user, $data['name'], $data['category']);

        $listing = new ProduceListing();
        $listing->user_id      = $user->id;
        $listing->name         = trim($data['name']);
        $listing->category     = $data['category'];
        $listing->stock_kg     = (int) $data['stock_kg'];
        $listing->price_per_kg = $data['price_per_kg'];
        $listing->harvest_date = $data['harvest_date'] ?? null;
        $listing->notes        = $data['notes'] ?? null;
        $listing->photo_path   = $data['photo_path'] ?? null;
        $listing->save();

        return $listing;
    }

    public function update(ProduceListing $listing, array $data, bool $isLocked = false): ProduceListing
    {
        if (! $isLocked) {
            $name     = $data['name'] ?? $listing->name;
            $category = $data['category'] ?? $listing->category;

            $this->ensureUniqueNameInCategory(
                $listing->owner()->first() ?? new User(['id' => $listing->user_id]),
                $name,
                $category,
                $listing->id
            );

            $listing->name         = trim($name);
            $listing->category     = $category;
            $listing->price_per_kg = $data['price_per_kg'] ?? $listing->price_per_kg;
        }

        $listing->stock_kg     = (int) $data['stock_kg'];
        $listing->harvest_date = $data['harvest_date'] ?? null;
        $listing->notes        = $data['notes'] ?? null;

        if (array_key_exists('photo_path', $data)) {
            $listing->photo_path = $data['photo_path'];
        }

        $listing->save();

        return $listing;
    }

    public function hasActiveOrders(ProduceListing $listing): bool
    {
        return (int) ($listing->active_count ?? 0) > 0;
    }

    public function hasOrderHistory(ProduceListing $listing): bool
    {
        return (int) ($listing->history_count ?? 0) > 0;
    }

    private function ensureUniqueNameInCategory(
        User $user,
        string $name,
        string $category,
        ?int $ignoreId = null
    ): void {
        $exists = ProduceListing::query()
            ->where('user_id', $user->id)
            ->where('category', $category)
            ->whereRaw('LOWER(TRIM(name)) = ?', [mb_strtolower(trim($name))])
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'name' => 'You already have a listing with this name in the selected category.',
            ]);
        }
    }
}