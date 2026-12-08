<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Food extends Model
{
    protected $table = 'foods';

    protected $fillable = [
        'business_id', 'name', 'type', 'photo', 'quantity_total',
        'quantity_left', 'note', 'pickup_deadline', 'status',
    ];

    protected function casts(): array
    {
        return ['pickup_deadline' => 'datetime'];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', 'available')
            ->where('quantity_left', '>', 0)
            ->where('pickup_deadline', '>', now());
    }

    public function returnStock(): void
    {
        if ($this->status === 'closed') {
            return;
        }

        $this->quantity_left++;

        if ($this->status === 'sold_out' && $this->pickup_deadline->isFuture()) {
            $this->status = 'available';
        }

        $this->save();
    }
}
