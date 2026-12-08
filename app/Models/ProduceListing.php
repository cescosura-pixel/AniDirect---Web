<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// NOTE: 'user_id' is deliberately NOT fillable; the controller sets the owner
// explicitly from the logged-in user (same approach as 'role' on User).
#[Fillable(['name', 'category', 'stock_kg', 'price_per_kg', 'harvest_date', 'notes', 'photo_path'])]
class ProduceListing extends Model
{
    /** Allowed categories (matches the dropdown on the inventory page). */
    public const CATEGORIES = ['Root Crops', 'Fruits', 'Vegetables'];

    /** Stock below this many kg is flagged "Low stock". */
    public const LOW_STOCK_KG = 2000;

    protected function casts(): array
    {
        return [
            'harvest_date' => 'date',
            'price_per_kg' => 'decimal:2',
        ];
    }

    public function owner(): BelongsTo      { return $this->belongsTo(User::class, 'user_id'); }
    public function orderItems(): HasMany   { return $this->hasMany(OrderItem::class); }

    public function isLowStock(): bool
    {
        return $this->stock_kg < self::LOW_STOCK_KG;
    }
}