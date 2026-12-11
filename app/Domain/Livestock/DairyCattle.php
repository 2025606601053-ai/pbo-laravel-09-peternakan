<?php

namespace App\Domain\Livestock;

class DairyCattle extends Livestock
{
    public function categoryLabel(): string
    {
        return 'Sapi Perah (DairyCattle)';
    }

    public function getFeedRuleDescription(): string
    {
        return '3% x populasi x bobot rata-rata (kg/hari)';
    }

    public function calculateDailyFeedKg(): float
    {
        return round($this->getPopulation() * $this->getAverageWeightKg() * 0.03, 2);
    }

    public function estimateDailyYield(): string
    {
        $liters = round($this->getPopulation() * 12.5, 1);
        return $liters . ' Liter';
    }

    public function harvestUnit(): string
    {
        return 'liter';
    }
}