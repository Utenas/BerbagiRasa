<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Claim extends Model
{
    protected $fillable = [
        'food_id', 'user_id', 'code', 'status', 'expires_at', 'picked_up_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'picked_up_at' => 'datetime',
        ];
    }

    public function food(): BelongsTo
    {
        return $this->belongsTo(Food::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public static function releaseExpired(): void
    {
        DB::transaction(function () {
            $overdue = static::with('food')
                ->where('status', 'active')
                ->where('expires_at', '<', now())
                ->lockForUpdate()
                ->get();

            foreach ($overdue as $claim) {
                $claim->update(['status' => 'expired']);
                $claim->food->returnStock();
            }
        });
    }
}
