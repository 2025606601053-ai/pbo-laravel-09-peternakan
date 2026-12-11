<?php

namespace Database\Seeders;

use App\Models\Barn;
use App\Models\FeedInventory;
use App\Models\FeedSchedule;
use App\Models\Harvest;
use App\Models\LivestockRecord;
use App\Models\User;
use App\Models\Vaccination;
use App\Models\WeightLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FarmSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@reyzasfarm.id'],
            ['name' => 'Reyza Admin', 'password' => Hash::make('password123'), 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'peternak@reyzasfarm.id'],
            ['name' => 'Peternak Lapangan', 'password' => Hash::make('password123'), 'role' => 'staff']
        );

        $barnCow = Barn::firstOrCreate(
            ['code' => 'KDG-SAPI-01'],
            ['name' => 'Kandang Sapi Perah Utama', 'livestock_type' => 'sapi_perah', 'capacity' => 30]
        );

        $barnPoultry = Barn::firstOrCreate(
            ['code' => 'KDG-UNGGAS-01'],
            ['name' => 'Kandang Unggas Blok A', 'livestock_type' => 'unggas', 'capacity' => 500]
        );

        $sapi = LivestockRecord::firstOrCreate(
            ['tag_code' => 'RF-SAPI-01'],
            [
                'barn_id' => $barnCow->id,
                'name' => 'Kelompok Sapi FH Laktasi',
                'category' => 'DairyCattle',
                'population_count' => 12,
                'initial_weight' => 420,
                'status' => 'aktif',
            ]
        );

        $unggas = LivestockRecord::firstOrCreate(
            ['tag_code' => 'RF-UNGGAS-01'],
            [
                'barn_id' => $barnPoultry->id,
                'name' => 'Ayam Petelur Batch 01',
                'category' => 'PoultryFlock',
                'population_count' => 200,
                'initial_weight' => 1.8,
                'status' => 'aktif',
            ]
        );

        $rumput = FeedInventory::firstOrCreate(
            ['feed_name' => 'Rumput Gajah & Konsentrat'],
            ['feed_type' => 'konsentrat', 'stock_kg' => 450, 'unit_price' => 4500]
        );

        FeedInventory::firstOrCreate(
            ['feed_name' => 'Pelet Layer Protein Tinggi'],
            ['feed_type' => 'pakan_ternak', 'stock_kg' => 180, 'unit_price' => 6800]
        );

        FeedSchedule::firstOrCreate(
            ['livestock_record_id' => $sapi->id, 'feed_inventory_id' => $rumput->id, 'scheduled_date' => now()->toDateString()],
            ['amount_kg' => 40, 'status' => 'terjadwal']
        );

        Vaccination::firstOrCreate(
            ['livestock_record_id' => $sapi->id, 'vaccine_name' => 'Vaksin PMK'],
            ['vaccination_date' => now()->toDateString(), 'next_due_date' => now()->addMonths(6)->toDateString()]
        );

        WeightLog::firstOrCreate(
            ['livestock_record_id' => $sapi->id, 'recorded_date' => now()->toDateString()],
            ['average_weight_kg' => 430, 'notes' => 'Penimbangan rutin mingguan']
        );

        Harvest::firstOrCreate(
            ['livestock_record_id' => $unggas->id, 'harvest_date' => now()->toDateString(), 'product_type' => 'telur'],
            ['quantity' => 170, 'unit' => 'butir']
        );
    }
}