<?php

namespace App\Http\Controllers;

use App\Models\Harvest;
use App\Models\Vaccination;
use App\Models\WeightLog;
use Illuminate\Http\Request;

class FarmActivityController extends Controller
{
    public function storeVaccination(Request $request)
    {
        $data = $request->validate([
            'livestock_record_id' => 'required|exists:livestock_records,id',
            'vaccine_name' => 'required|string|max:100',
            'vaccination_date' => 'required|date',
            'next_due_date' => 'nullable|date',
        ]);

        Vaccination::create($data);
        return back()->with('success', 'Catatan vaksinasi berhasil disimpan.');
    }

    public function storeWeightLog(Request $request)
    {
        $data = $request->validate([
            'livestock_record_id' => 'required|exists:livestock_records,id',
            'recorded_date' => 'required|date',
            'average_weight_kg' => 'required|numeric|min:0.1',
            'notes' => 'nullable|string|max:255',
        ]);

        WeightLog::create($data);
        return back()->with('success', 'Catatan bobot berkala berhasil disimpan.');
    }

    public function storeHarvest(Request $request)
    {
        $data = $request->validate([
            'livestock_record_id' => 'required|exists:livestock_records,id',
            'harvest_date' => 'required|date',
            'product_type' => 'required|string|max:40',
            'quantity' => 'required|numeric|min:0.1',
            'unit' => 'required|string|max:20',
        ]);

        Harvest::create($data);
        return back()->with('success', 'Catatan hasil panen berhasil disimpan.');
    }
}