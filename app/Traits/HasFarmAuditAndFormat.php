<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;

trait HasFarmAuditAndFormat
{
    public function formatWeightKg(float $kg): string
    {
        return number_format($kg, 2, ',', '.') . ' kg';
    }

    public function formatCurrencyIdr(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    protected function writeFarmLog(string $event, array $context = []): void
    {
        Log::info("[ReyzasFarm] {$event}", $context);
    }
}