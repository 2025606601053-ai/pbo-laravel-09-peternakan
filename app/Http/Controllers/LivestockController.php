<?php

namespace App\Http\Controllers;

use App\Models\LivestockRecord;
use Illuminate\Http\Request;

class LivestockController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'barn_id' => 'required|exists:barns,id',
            'tag_code' => 'required|string|max:30|unique:livestock_records,tag_code',
            'name' => 'required|string|max:100',
            'category' => 'required|in:DairyCattle,PoultryFlock',
            'population_count' => 'required|integer|min:1',
            'initial_weight' => 'required|numeric|min:0.1',
        ]);

        LivestockRecord::create($data);
        return back()->with('success', 'Data ternak berhasil ditambahkan.');
    }

    public function update(Request $request, LivestockRecord $livestock)
    {
        $data = $request->validate([
            'barn_id' => 'required|exists:barns,id',
            'name' => 'required|string|max:100',
            'category' => 'required|in:DairyCattle,PoultryFlock',
            'population_count' => 'required|integer|min:1',
            'initial_weight' => 'required|numeric|min:0.1',
            'status' => 'required|string|max:30',
        ]);

        $livestock->update($data);
        return back()->with('success', 'Data ternak berhasil diperbarui.');
    }

    public function destroy(LivestockRecord $livestock)
    {
        $livestock->delete();
        return back()->with('success', 'Data ternak berhasil dihapus.');
    }
}