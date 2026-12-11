<?php

namespace Tests\Unit;

use App\Domain\Livestock\DairyCattle;
use App\Domain\Livestock\PoultryFlock;
use App\Exceptions\InsufficientFeedException;
use App\Models\FeedInventory;
use App\Services\FeedCalculationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FarmPboTest extends TestCase
{
    use RefreshDatabase;

    public function test_polymorphism_calculates_daily_feed_and_yield(): void
    {
        $cow = new DairyCattle('RF-SAPI-01', 10, 400.0);
        $poultry = new PoultryFlock('RF-UNGGAS-01', 100, 1.5);

        $this->assertEquals(120.0, $cow->calculateDailyFeedKg());
        $this->assertEquals(12.0, $poultry->calculateDailyFeedKg());
        $this->assertEquals('125 Liter', $cow->estimateDailyYield());
        $this->assertEquals('85 Butir', $poultry->estimateDailyYield());
    }

    public function test_consume_feed_stock_deducts_and_throws_exception_when_insufficient(): void
    {
        $feed = FeedInventory::create([
            'feed_name' => 'Konsentrat Uji',
            'feed_type' => 'konsentrat',
            'stock_kg' => 50.0,
            'unit_price' => 5000,
        ]);

        $service = new FeedCalculationService();
        $remaining = $service->consumeFeedStock($feed, 20.0);
        $this->assertEquals(30.0, $remaining);

        $this->expectException(InsufficientFeedException::class);
        $service->consumeFeedStock($feed, 100.0);
    }
}