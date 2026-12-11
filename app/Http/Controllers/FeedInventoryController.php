<?php

namespace App\Http\Controllers;

use App\Models\FeedInventory;
use Illuminate\Http\Request;

class FeedInventoryController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'feed_name' => 'required|string|max:100',
            'feed_type' => 'required|string|max:50',
            'stock_kg' => 'required|numeric|min:0',
            'unit_price' => 'required|numeric|min:0',
        ]);

        FeedInventory::create($data);
        return back()->with('success', 'Stok pakan berhasil ditambahkan.');
    }

    public function update(Request $request, FeedInventory $feed)
    {
        $data = $request->validate([
            'feed_name' => 'required|string|max:100',
            'feed_type' => 'required|string|max:50',
            'stock_kg' => 'required|numeric|min:0',
            'unit_price' => 'required|numeric|min:0',
        ]);

        $feed->update($data);
        return back()->with('success', 'Stok pakan berhasil diperbarui.');
    }

    public function destroy(FeedInventory $feed)
    {
        $feed->delete();
        return back()->with('success', 'Stok pakan berhasil dihapus.');
    }
}