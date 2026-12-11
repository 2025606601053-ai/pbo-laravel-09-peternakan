<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vaccination extends Model
{
    use HasFactory;

    protected $fillable = ['livestock_record_id', 'vaccine_name', 'vaccination_date', 'next_due_date'];

    public function livestockRecord(): BelongsTo
    {
        return $this->belongsTo(LivestockRecord::class);
    }
}