<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeightLog extends Model
{
    use HasFactory;

    protected $fillable = ['livestock_record_id', 'recorded_date', 'average_weight_kg', 'notes'];

    public function livestockRecord(): BelongsTo
    {
        return $this->belongsTo(LivestockRecord::class);
    }
}