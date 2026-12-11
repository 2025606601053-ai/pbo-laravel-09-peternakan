<?php

namespace App\Domain\Livestock;

class PoultryFlock extends Livestock
{
    public function categoryLabel(): string
    {
        return 'Unggas (PoultryFlock)';
    }

    public function getFeedRuleDescription(): string
    {
        return '0,12 kg x populasi (kg/hari)';
    }

    public function calculateDailyFeedKg(): float
    {
        return round($this->getPopulation() * 0.12, 2);
    }

    public function estimateDailyYield(): string
    {
        $eggs = (int) round($this->getPopulation() * 0.85);
        return $eggs . ' Butir';
    }

    public function harvestUnit(): string
    {
        return 'butir';
    }
}