<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const PENDING   = 'pending';
    public const ACCEPTED  = 'accepted';
    public const COMPLETED = 'completed';
    public const REJECTED  = 'rejected';
    public const CANCELLED = 'cancelled';

    /** status => [label, badge class] */
    public const STATUSES = [
        self::PENDING   => ['Pending',   'warn'],
        self::ACCEPTED  => ['Accepted',  'ok'],
        self::COMPLETED => ['Completed', 'info'],
        self::REJECTED  => ['Rejected',  'err'],
        self::CANCELLED => ['Cancelled', 'err'],
    ];

    /** Statuses that still hold stock / count as a live commitment. */
    public const ACTIVE = [self::PENDING, self::ACCEPTED];

    /** Statuses that count as real money (confirmed by the cooperative). */
    public const CONFIRMED = [self::ACCEPTED, self::COMPLETED];

    // Set explicitly by the controller, never from request input.
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return ['delivery_date' => 'date', 'total' => 'decimal:2'];
    }

    public function buyer(): BelongsTo { return $this->belongsTo(User::class, 'buyer_id'); }
    public function coop(): BelongsTo  { return $this->belongsTo(User::class, 'coop_id'); }
    public function items(): HasMany   { return $this->hasMany(OrderItem::class); }
    public function events(): HasMany  { return $this->hasMany(OrderEvent::class); }

    public function label(): string { return self::STATUSES[$this->status][0] ?? ucfirst($this->status); }
    public function badge(): string { return self::STATUSES[$this->status][1] ?? 'info'; }
    public function isActive(): bool { return in_array($this->status, self::ACTIVE, true); }

    public function totalKg(): int { return (int) $this->items->sum('quantity_kg'); }

    public function summary(): string
    {
        return $this->items->map(fn ($i) => $i->name . ' ' . number_format($i->quantity_kg) . ' kg')->implode(', ');
    }
}
