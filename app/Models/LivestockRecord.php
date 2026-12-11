<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LivestockRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'barn_id',
        'tag_code',
        'name',
        'category',
        'population_count',
        'initial_weight',
        'status',
    ];

    public function barn(): BelongsTo
    {
        return $this->belongsTo(Barn::class);
    }

    public function feedSchedules(): HasMany
    {
        return $this->hasMany(FeedSchedule::class);
    }

    public function vaccinations(): HasMany
    {
        return $this->hasMany(Vaccination::class);
    }

    public function weightLogs(): HasMany
    {
        return $this->hasMany(WeightLog::class);
    }

    public function harvests(): HasMany
    {
        return $this->hasMany(Harvest::class);
    }
}