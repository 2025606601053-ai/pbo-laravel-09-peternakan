<?php

namespace App\Interfaces;

interface FeedRationInterface
{
    public function calculateDailyFeedKg(): float;

    public function getFeedRuleDescription(): string;
}