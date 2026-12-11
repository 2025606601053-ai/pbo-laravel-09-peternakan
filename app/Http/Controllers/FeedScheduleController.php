<?php

namespace App\Http\Controllers;

use App\Models\FeedInventory;
use App\Models\FeedSchedule;
use App\Services\FeedCalculationService;
use Illuminate\Http\Request;

class FeedScheduleController extends Controller
{
    public function store(Request $request, FeedCalculationService $feedService)
    {
        $data = $request->validate([
            'livestock_record_id' => 'required|exists:livestock_records,id',
            'feed_inventory_id' => 'required|exists:feed_inventories,id',
            'scheduled_date' => 'required|date',
            'amount_kg' => 'required|numeric|min:0.1',
        ]);

        $feed = FeedInventory::findOrFail($data['feed_inventory_id']);
        $remaining = $feedService->consumeFeedStock($feed, (float) $data['amount_kg']);

        FeedSchedule::create([
            ...$data,
            'status' => 'terjadwal',
        ]);

        return back()->with('success', "Jadwal pakan tersimpan. Sisa stok {$feed->feed_name}: {$remaining} kg.");
    }

    public function destroy(FeedSchedule $schedule)
    {
        $schedule->delete();
        return back()->with('success', 'Jadwal pakan berhasil dihapus.');
    }
}