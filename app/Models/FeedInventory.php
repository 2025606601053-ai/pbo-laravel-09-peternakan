<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeedInventory extends Model
{
    use HasFactory;

    protected $fillable = ['feed_name', 'feed_type', 'stock_kg', 'unit_price'];

    public function feedSchedules(): HasMany
    {
        return $this->hasMany(FeedSchedule::class);
    }
}