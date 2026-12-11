<?php

namespace App\Http\Controllers;

use App\Models\Barn;
use Illuminate\Http\Request;

class BarnController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:20|unique:barns,code',
            'name' => 'required|string|max:100',
            'livestock_type' => 'required|in:sapi_perah,unggas',
            'capacity' => 'required|integer|min:1',
        ]);

        Barn::create($data);
        return back()->with('success', 'Data kandang berhasil ditambahkan.');
    }

    public function update(Request $request, Barn $barn)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'livestock_type' => 'required|in:sapi_perah,unggas',
            'capacity' => 'required|integer|min:1',
        ]);

        $barn->update($data);
        return back()->with('success', 'Data kandang berhasil diperbarui.');
    }

    public function destroy(Barn $barn)
    {
        $barn->delete();
        return back()->with('success', 'Data kandang berhasil dihapus.');
    }
}