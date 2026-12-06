<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One recorded step of an order's life (placed, accepted, ...). Written by the services only. */
class OrderEvent extends Model
{
    /** type => label shown in the order history */
    public const LABELS = [
        'placed'    => 'Order placed',
        'accepted'  => 'Accepted by cooperative',
        'rejected'  => 'Rejected by cooperative',
        'cancelled' => 'Cancelled by buyer',
        'completed' => 'Receipt confirmed by buyer',
    ];

    protected $guarded = ['*'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2'];
    }

    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
    public function actor(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }

    public function label(): string { return self::LABELS[$this->type] ?? ucfirst($this->type); }
}
