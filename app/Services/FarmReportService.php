<?php

namespace App\Services;

use App\Models\FeedInventory;
use App\Models\FeedSchedule;
use App\Models\Harvest;
use App\Models\LivestockRecord;
use App\Models\Vaccination;
use App\Models\WeightLog;
use App\Traits\HasFarmAuditAndFormat;

class FarmReportService
{
    use HasFarmAuditAndFormat;

    public function buildSummary(): array
    {
        $feeds = FeedInventory::orderBy('feed_name')->get();
        $totalStockKg = (float) $feeds->sum('stock_kg');
        $totalStockValue = (float) $feeds->sum(fn ($f) => (float) $f->stock_kg * (float) $f->unit_price);

        $livestocks = LivestockRecord::with(['barn', 'weightLogs', 'harvests', 'vaccinations'])->get();
        $totalRecommendedDailyFeed = 0.0;

        foreach ($livestocks as $record) {
            $domain = FeedCalculationService::buildDomainObject($record);
            $totalRecommendedDailyFeed += $domain->calculateDailyFeedKg();
        }

        return [
            'total_population' => (int) $livestocks->sum('population_count'),
            'total_livestock_groups' => $livestocks->count(),
            'total_stock_kg' => round($totalStockKg, 2),
            'total_stock_value_formatted' => $this->formatCurrencyIdr($totalStockValue),
            'total_recommended_daily_feed' => round($totalRecommendedDailyFeed, 2),
            'total_scheduled_feed_kg' => round((float) FeedSchedule::sum('amount_kg'), 2),
            'total_vaccinations' => Vaccination::count(),
            'total_weight_logs' => WeightLog::count(),
            'total_harvest_records' => Harvest::count(),
        ];
    }
}