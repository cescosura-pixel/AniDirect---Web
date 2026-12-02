<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return ['price_per_kg' => 'decimal:2', 'subtotal' => 'decimal:2'];
    }

    public function order(): BelongsTo   { return $this->belongsTo(Order::class); }
    public function listing(): BelongsTo { return $this->belongsTo(ProduceListing::class, 'produce_listing_id'); }
}
