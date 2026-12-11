@extends('layouts.farm')

@section('title', "Laporan Rekap — Reyza's Farm")

@section('content')
<div class="bg-white rounded-2xl border border-stone-200 p-6 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-extrabold text-stone-900">Laporan Rekapitulasi Peternakan & Pakan</h2>
            <p class="text-xs text-stone-500">Ringkasan stok pakan, populasi ternak, dan catatan hasil panen Reyza's Farm</p>
        </div>
        <button onclick="window.print()" class="bg-emerald-800 hover:bg-emerald-900 text-white px-4 py-2 rounded-lg text-sm font-semibold">
            Cetak / Simpan PDF
        </button>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
        <div class="p-4 rounded-xl bg-stone-50 border">
            <div class="text-xs text-stone-500">Kelompok Ternak</div>
            <div class="text-xl font-bold">{{ $summary['total_livestock_groups'] }}</div>
        </div>
        <div class="p-4 rounded-xl bg-stone-50 border">
            <div class="text-xs text-stone-500">Total Pakan Terjadwal</div>
            <div class="text-xl font-bold">{{ $summary['total_scheduled_feed_kg'] }} kg</div>
        </div>
        <div class="p-4 rounded-xl bg-stone-50 border">
            <div class="text-xs text-stone-500">Catatan Vaksinasi & Bobot</div>
            <div class="text-xl font-bold">{{ $summary['total_vaccinations'] }} / {{ $summary['total_weight_logs'] }}</div>
        </div>
        <div class="p-4 rounded-xl bg-stone-50 border">
            <div class="text-xs text-stone-500">Total Catatan Panen</div>
            <div class="text-xl font-bold">{{ $summary['total_harvest_records'] }}</div>
        </div>
    </div>

    <div>
        <h3 class="font-bold text-stone-900 mb-2">Rekap Hasil Panen</h3>
        <table class="w-full text-sm text-left border-collapse">
            <thead>
                <tr class="border-b bg-stone-50 text-xs text-stone-600 uppercase">
                    <th class="py-2 px-3">Tanggal</th>
                    <th class="py-2 px-3">Kode Ternak</th>
                    <th class="py-2 px-3">Produk</th>
                    <th class="py-2 px-3">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($harvests as $h)
                    <tr class="border-b">
                        <td class="py-2 px-3">{{ $h->harvest_date }}</td>
                        <td class="py-2 px-3 font-mono">{{ $h->livestockRecord->tag_code }}</td>
                        <td class="py-2 px-3">{{ $h->product_type }}</td>
                        <td class="py-2 px-3 font-bold">{{ $h->quantity }} {{ $h->unit }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-4 text-center text-stone-500">Belum ada data panen.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection