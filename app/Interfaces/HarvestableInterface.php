<?php

namespace App\Interfaces;

interface HarvestableInterface
{
    public function estimateDailyYield(): string;

    public function harvestUnit(): string;
}