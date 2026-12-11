<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barn extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'livestock_type', 'capacity'];

    public function livestockRecords(): HasMany
    {
        return $this->hasMany(LivestockRecord::class);
    }
}