<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'livestock_record_id',
        'feed_inventory_id',
        'scheduled_date',
        'amount_kg',
        'status',
    ];

    public function livestockRecord(): BelongsTo
    {
        return $this->belongsTo(LivestockRecord::class);
    }

    public function feedInventory(): BelongsTo
    {
        return $this->belongsTo(FeedInventory::class);
    }
}