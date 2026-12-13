<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = ['claim_id', 'rating', 'comment', 'photo'];

    public function claim(): BelongsTo
    {
        return $this->belongsTo(Claim::class);
    }
}
