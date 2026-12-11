<?php

namespace App\Services;

use App\Domain\Livestock\DairyCattle;
use App\Domain\Livestock\Livestock;
use App\Domain\Livestock\PoultryFlock;
use App\Exceptions\InsufficientFeedException;
use App\Models\FeedInventory;
use App\Models\LivestockRecord;
use App\Traits\HasFarmAuditAndFormat;
use Illuminate\Support\Facades\DB;

class FeedCalculationService
{
    use HasFarmAuditAndFormat;

    public static function buildDomainObject(LivestockRecord $record): Livestock
    {
        $latestWeight = $record->weightLogs()->latest('recorded_date')->latest('id')->first();
        $weight = $latestWeight ? (float) $latestWeight->average_weight_kg : (float) $record->initial_weight;

        return match ($record->category) {
            'PoultryFlock' => new PoultryFlock($record->tag_code, (int) $record->population_count, $weight),
            default => new DairyCattle($record->tag_code, (int) $record->population_count, $weight),
        };
    }

    final public function consumeFeedStock(FeedInventory $feed, float $neededKg): float
    {
        if ($neededKg <= 0) {
            throw new InsufficientFeedException('Jumlah pakan yang dijadwalkan harus lebih dari 0 kg.');
        }

        return DB::transaction(function () use ($feed, $neededKg) {
            $lockedFeed = FeedInventory::query()->lockForUpdate()->findOrFail($feed->id);
            $currentStock = (float) $lockedFeed->stock_kg;

            if ($currentStock < $neededKg) {
                throw new InsufficientFeedException(
                    "Stok {$lockedFeed->feed_name} tersisa {$currentStock} kg, tidak mencukupi kebutuhan {$neededKg} kg."
                );
            }

            $remaining = round($currentStock - $neededKg, 2);
            $lockedFeed->update(['stock_kg' => $remaining]);

            $this->writeFarmLog('Stok pakan dikurangi', [
                'feed_id' => $lockedFeed->id,
                'feed_name' => $lockedFeed->feed_name,
                'used_kg' => $neededKg,
                'remaining_kg' => $remaining,
            ]);

            return $remaining;
        });
    }
}