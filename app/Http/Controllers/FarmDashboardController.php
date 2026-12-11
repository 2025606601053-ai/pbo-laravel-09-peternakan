<?php

namespace App\Http\Controllers;

use App\Models\Barn;
use App\Models\FeedInventory;
use App\Models\FeedSchedule;
use App\Models\Harvest;
use App\Models\LivestockRecord;
use App\Models\Vaccination;
use App\Models\WeightLog;
use App\Services\FarmReportService;
use App\Services\FeedCalculationService;
use Illuminate\Http\Request;

class FarmDashboardController extends Controller
{
    public function index(Request $request, FarmReportService $reportService)
    {
        $search = trim((string) $request->query('q', ''));
        $categoryFilter = trim((string) $request->query('category', ''));
        $barnFilter = trim((string) $request->query('barn_id', ''));

        $livestocks = LivestockRecord::query()
            ->with(['barn', 'weightLogs', 'vaccinations', 'harvests'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('tag_code', 'like', "%{$search}%");
                });
            })
            ->when($categoryFilter !== '', fn ($q) => $q->where('category', $categoryFilter))
            ->when($barnFilter !== '', fn ($q) => $q->where('barn_id', $barnFilter))
            ->latest()
            ->get()
            ->map(function (LivestockRecord $record) {
                $domain = FeedCalculationService::buildDomainObject($record);
                $latestWeight = $record->weightLogs()->latest('recorded_date')->latest('id')->first();
                $record->active_weight = $latestWeight ? (float) $latestWeight->average_weight_kg : (float) $record->initial_weight;
                $record->recommended_daily_feed = $domain->calculateDailyFeedKg();
                $record->feed_rule = $domain->getFeedRuleDescription();
                $record->estimated_yield = $domain->estimateDailyYield();
                $record->category_label = $domain->categoryLabel();
                return $record;
            });

        return view('farm.dashboard', [
            'summary' => $reportService->buildSummary(),
            'barns' => Barn::withCount('livestockRecords')->orderBy('name')->get(),
            'allLivestocks' => LivestockRecord::orderBy('tag_code')->get(),
            'livestocks' => $livestocks,
            'feeds' => FeedInventory::orderBy('feed_name')->get(),
            'schedules' => FeedSchedule::with(['livestockRecord', 'feedInventory'])->latest()->take(10)->get(),
            'vaccinations' => Vaccination::with('livestockRecord')->latest()->take(10)->get(),
            'weightLogs' => WeightLog::with('livestockRecord')->latest()->take(10)->get(),
            'harvests' => Harvest::with('livestockRecord')->latest()->take(10)->get(),
            'search' => $search,
            'categoryFilter' => $categoryFilter,
            'barnFilter' => $barnFilter,
        ]);
    }

    public function report(FarmReportService $reportService)
    {
        return view('farm.report', [
            'summary' => $reportService->buildSummary(),
            'livestocks' => LivestockRecord::with(['barn', 'weightLogs', 'harvests', 'vaccinations'])->orderBy('tag_code')->get(),
            'feeds' => FeedInventory::withCount('feedSchedules')->orderBy('feed_name')->get(),
            'harvests' => Harvest::with('livestockRecord')->latest('harvest_date')->get(),
        ]);
    }
}