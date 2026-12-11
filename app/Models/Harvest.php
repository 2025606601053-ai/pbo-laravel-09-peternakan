<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Harvest extends Model
{
    use HasFactory;

    protected $fillable = ['livestock_record_id', 'harvest_date', 'product_type', 'quantity', 'unit'];

    public function livestockRecord(): BelongsTo
    {
        return $this->belongsTo(LivestockRecord::class);
    }
}