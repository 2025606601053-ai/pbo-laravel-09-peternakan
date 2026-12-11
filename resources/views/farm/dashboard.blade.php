@extends('layouts.farm')

@section('title', "Dashboard — Reyza's Farm")

@section('content')
<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl p-4 border border-stone-200 flex items-center gap-3">
        <svg class="w-12 h-12 shrink-0" viewBox="0 0 48 48" fill="none">
            <rect width="48" height="48" rx="12" fill="#ecfdf5"/>
            <ellipse cx="23" cy="27" rx="11" ry="7" fill="#059669"/>
            <circle cx="34" cy="22" r="4.5" fill="#065f46"/>
        </svg>
        <div>
            <p class="text-xs text-stone-500">Total Populasi Ternak</p>
            <p class="text-2xl font-extrabold text-emerald-950">{{ number_format($summary['total_population']) }} Ekor</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-4 border border-stone-200 flex items-center gap-3">
        <svg class="w-12 h-12 shrink-0" viewBox="0 0 48 48" fill="none">
            <rect width="48" height="48" rx="12" fill="#fffbeb"/>
            <path d="M14 34L24 14L34 34H14Z" fill="#d97706"/>
            <circle cx="24" cy="28" r="2.5" fill="#78350f"/>
        </svg>
        <div>
            <p class="text-xs text-stone-500">Total Stok Pakan</p>
            <p class="text-2xl font-extrabold text-amber-700">{{ number_format($summary['total_stock_kg'], 1) }} kg</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-4 border border-stone-200 flex items-center gap-3">
        <svg class="w-12 h-12 shrink-0" viewBox="0 0 48 48" fill="none">
            <rect width="48" height="48" rx="12" fill="#f0fdf4"/>
            <path d="M14 31C18 22 28 18 35 15C32 23 27 31 18 34L14 31Z" fill="#16a34a"/>
        </svg>
        <div>
            <p class="text-xs text-stone-500">Rekomendasi Pakan/Hari</p>
            <p class="text-2xl font-extrabold text-emerald-800">{{ number_format($summary['total_recommended_daily_feed'], 1) }} kg</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-4 border border-stone-200 flex items-center gap-3">
        <svg class="w-12 h-12 shrink-0" viewBox="0 0 48 48" fill="none">
            <rect width="48" height="48" rx="12" fill="#eff6ff"/>
            <rect x="13" y="16" width="22" height="18" rx="4" fill="#2563eb"/>
            <path d="M19 25H29M24 20V30" stroke="#fff" stroke-width="2.5" stroke-linecap="round"/>
        </svg>
        <div>
            <p class="text-xs text-stone-500">Nilai Inventaris Pakan</p>
            <p class="text-lg font-extrabold text-blue-900">{{ $summary['total_stock_value_formatted'] }}</p>
        </div>
    </div>
</section>

<section class="bg-white rounded-2xl border border-stone-200 p-6 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-stone-900">Data Ternak & Kalkulasi Polimorfisme PBO</h2>
            <p class="text-xs text-stone-500">Menghitung kebutuhan pakan harian dan estimasi hasil secara otomatis berdasarkan class domain</p>
        </div>

        <form method="GET" action="{{ route('farm.dashboard') }}" class="flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode tag / nama..."
                   class="border border-stone-300 rounded-lg px-3 py-1.5 text-sm">
            <select name="category" class="border border-stone-300 rounded-lg px-3 py-1.5 text-sm">
                <option value="">Semua Kategori</option>
                <option value="DairyCattle" @selected($categoryFilter === 'DairyCattle')>DairyCattle</option>
                <option value="PoultryFlock" @selected($categoryFilter === 'PoultryFlock')>PoultryFlock</option>
            </select>
            <select name="barn_id" class="border border-stone-300 rounded-lg px-3 py-1.5 text-sm">
                <option value="">Semua Kandang</option>
                @foreach($barns as $barn)
                    <option value="{{ $barn->id }}" @selected((string)$barnFilter === (string)$barn->id)>{{ $barn->name }}</option>
                @endforeach
            </select>
            <button class="bg-emerald-800 hover:bg-emerald-900 text-white px-4 py-1.5 rounded-lg text-sm font-semibold">
                Filter
            </button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead>
                <tr class="border-b bg-stone-50 text-stone-600 text-xs uppercase">
                    <th class="py-2.5 px-3">Kode</th>
                    <th class="py-2.5 px-3">Kelompok</th>
                    <th class="py-2.5 px-3">Kandang</th>
                    <th class="py-2.5 px-3">Kategori PBO</th>
                    <th class="py-2.5 px-3">Bobot Aktif</th>
                    <th class="py-2.5 px-3">Pakan/Hari</th>
                    <th class="py-2.5 px-3">Estimasi Hasil</th>
                    <th class="py-2.5 px-3">Update Populasi & Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($livestocks as $item)
                    <tr class="border-b align-top">
                        <td class="py-2.5 px-3 font-mono font-bold text-stone-900">{{ $item->tag_code }}</td>
                        <td class="py-2.5 px-3">{{ $item->name }}</td>
                        <td class="py-2.5 px-3">{{ $item->barn->name }}</td>
                        <td class="py-2.5 px-3">
                            <span class="font-semibold text-stone-800">{{ $item->category_label }}</span>
                            <div class="text-xs text-stone-500">{{ $item->feed_rule }}</div>
                        </td>
                        <td class="py-2.5 px-3">{{ $item->active_weight }} kg</td>
                        <td class="py-2.5 px-3 font-bold text-emerald-800">{{ $item->recommended_daily_feed }} kg</td>
                        <td class="py-2.5 px-3">{{ $item->estimated_yield }}/hari</td>
                        <td class="py-2.5 px-3 space-y-1.5">
                            <form method="POST" action="{{ route('livestocks.update', $item) }}" class="flex items-center gap-1">
                                @csrf @method('PUT')
                                <input type="hidden" name="barn_id" value="{{ $item->barn_id }}">
                                <input type="hidden" name="name" value="{{ $item->name }}">
                                <input type="hidden" name="category" value="{{ $item->category }}">
                                <input type="hidden" name="initial_weight" value="{{ $item->initial_weight }}">
                                <input type="hidden" name="status" value="{{ $item->status }}">
                                <input type="number" name="population_count" value="{{ $item->population_count }}" min="1"
                                       class="w-16 border rounded px-1.5 py-1 text-xs">
                                <button class="bg-stone-800 hover:bg-stone-950 text-white px-2 py-1 rounded text-xs">
                                    Update
                                </button>
                            </form>
                            @if(auth()->user()->role === 'admin')
                                <form method="POST" action="{{ route('livestocks.destroy', $item) }}">
                                    @csrf @method('DELETE')
                                    <button class="text-rose-600 hover:underline text-xs font-medium">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-5 text-center text-stone-500">Tidak ada data ternak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <form method="POST" action="{{ route('barns.store') }}" class="bg-white rounded-2xl border border-stone-200 p-6 space-y-3">
        @csrf
        <h3 class="font-bold text-stone-900">1. Tambah Kandang</h3>
        <div class="grid grid-cols-2 gap-2">
            <input type="text" name="code" placeholder="Kode (mis. KDG-02)" required class="border rounded-lg px-3 py-2 text-sm">
            <input type="text" name="name" placeholder="Nama Kandang" required class="border rounded-lg px-3 py-2 text-sm">
        </div>
        <div class="grid grid-cols-2 gap-2">
            <select name="livestock_type" class="border rounded-lg px-3 py-2 text-sm">
                <option value="sapi_perah">sapi_perah</option>
                <option value="unggas">unggas</option>
            </select>
            <input type="number" name="capacity" placeholder="Kapasitas" min="1" required class="border rounded-lg px-3 py-2 text-sm">
        </div>
        <button class="bg-emerald-800 hover:bg-emerald-900 text-white px-4 py-2 rounded-lg text-sm font-semibold">
            Simpan Kandang
        </button>
    </form>

    <form method="POST" action="{{ route('livestocks.store') }}" class="bg-white rounded-2xl border border-stone-200 p-6 space-y-3">
        @csrf
        <h3 class="font-bold text-stone-900">2. Tambah Data Ternak</h3>
        <select name="barn_id" required class="w-full border rounded-lg px-3 py-2 text-sm">
            @foreach($barns as $barn)
                <option value="{{ $barn->id }}">{{ $barn->code }} - {{ $barn->name }}</option>
            @endforeach
        </select>
        <div class="grid grid-cols-2 gap-2">
            <input type="text" name="tag_code" placeholder="Kode Tag (mis. RF-SAPI-02)" required class="border rounded-lg px-3 py-2 text-sm">
            <input type="text" name="name" placeholder="Nama Kelompok" required class="border rounded-lg px-3 py-2 text-sm">
        </div>
        <div class="grid grid-cols-3 gap-2">
            <select name="category" class="border rounded-lg px-3 py-2 text-sm">
                <option value="DairyCattle">DairyCattle</option>
                <option value="PoultryFlock">PoultryFlock</option>
            </select>
            <input type="number" name="population_count" placeholder="Populasi" min="1" required class="border rounded-lg px-3 py-2 text-sm">
            <input type="number" step="0.1" name="initial_weight" placeholder="Bobot (kg)" min="0.1" required class="border rounded-lg px-3 py-2 text-sm">
        </div>
        <button class="bg-emerald-800 hover:bg-emerald-900 text-white px-4 py-2 rounded-lg text-sm font-semibold">
            Simpan Ternak
        </button>
    </form>

    <form method="POST" action="{{ route('feeds.store') }}" class="bg-white rounded-2xl border border-stone-200 p-6 space-y-3">
        @csrf
        <h3 class="font-bold text-stone-900">3. Tambah Stok Pakan</h3>
        <div class="grid grid-cols-2 gap-2">
            <input type="text" name="feed_name" placeholder="Nama Pakan" required class="border rounded-lg px-3 py-2 text-sm">
            <input type="text" name="feed_type" placeholder="Jenis (konsentrat/hijauan)" required class="border rounded-lg px-3 py-2 text-sm">
        </div>
        <div class="grid grid-cols-2 gap-2">
            <input type="number" step="0.1" name="stock_kg" placeholder="Stok (kg)" min="0" required class="border rounded-lg px-3 py-2 text-sm">
            <input type="number" step="1" name="unit_price" placeholder="Harga / kg (Rp)" min="0" required class="border rounded-lg px-3 py-2 text-sm">
        </div>
        <button class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
            Simpan Pakan
        </button>
    </form>

    <form method="POST" action="{{ route('schedules.store') }}" class="bg-white rounded-2xl border border-stone-200 p-6 space-y-3">
        @csrf
        <h3 class="font-bold text-stone-900">4. Jadwal Pakan & Potong Stok (Uji InsufficientFeedException)</h3>
        <select name="livestock_record_id" required class="w-full border rounded-lg px-3 py-2 text-sm">
            @foreach($allLivestocks as $item)
                <option value="{{ $item->id }}">{{ $item->tag_code }} - {{ $item->name }}</option>
            @endforeach
        </select>
        <select name="feed_inventory_id" required class="w-full border rounded-lg px-3 py-2 text-sm">
            @foreach($feeds as $feed)
                <option value="{{ $feed->id }}">{{ $feed->feed_name }} (Sisa: {{ $feed->stock_kg }} kg)</option>
            @endforeach
        </select>
        <div class="grid grid-cols-2 gap-2">
            <input type="date" name="scheduled_date" value="{{ now()->toDateString() }}" required class="border rounded-lg px-3 py-2 text-sm">
            <input type="number" step="0.1" name="amount_kg" placeholder="Jumlah Pakan (kg)" min="0.1" required class="border rounded-lg px-3 py-2 text-sm">
        </div>
        <button class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
            Catat & Potong Stok
        </button>
    </form>
</section>

<section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <form method="POST" action="{{ route('vaccinations.store') }}" class="bg-white rounded-2xl border border-stone-200 p-5 space-y-2.5">
        @csrf
        <h3 class="font-bold text-stone-900">Input Vaksinasi</h3>
        <select name="livestock_record_id" required class="w-full border rounded-lg px-3 py-2 text-sm">
            @foreach($allLivestocks as $item)
                <option value="{{ $item->id }}">{{ $item->tag_code }} - {{ $item->name }}</option>
            @endforeach
        </select>
        <input type="text" name="vaccine_name" placeholder="Nama Vaksin (mis. Vaksin ND)" required class="w-full border rounded-lg px-3 py-2 text-sm">
        <div class="grid grid-cols-2 gap-2">
            <input type="date" name="vaccination_date" value="{{ now()->toDateString() }}" required class="border rounded-lg px-2 py-2 text-xs">
            <input type="date" name="next_due_date" class="border rounded-lg px-2 py-2 text-xs">
        </div>
        <button class="bg-emerald-800 hover:bg-emerald-900 text-white px-4 py-2 rounded-lg text-sm font-semibold">
            Simpan Vaksinasi
        </button>
    </form>

    <form method="POST" action="{{ route('weight-logs.store') }}" class="bg-white rounded-2xl border border-stone-200 p-5 space-y-2.5">
        @csrf
        <h3 class="font-bold text-stone-900">Input Bobot Berkala</h3>
        <select name="livestock_record_id" required class="w-full border rounded-lg px-3 py-2 text-sm">
            @foreach($allLivestocks as $item)
                <option value="{{ $item->id }}">{{ $item->tag_code }} - {{ $item->name }}</option>
            @endforeach
        </select>
        <div class="grid grid-cols-2 gap-2">
            <input type="number" step="0.1" name="average_weight_kg" placeholder="Bobot (kg)" min="0.1" required class="border rounded-lg px-3 py-2 text-sm">
            <input type="date" name="recorded_date" value="{{ now()->toDateString() }}" required class="border rounded-lg px-2 py-2 text-xs">
        </div>
        <input type="text" name="notes" placeholder="Catatan kondisi ternak (opsional)" class="w-full border rounded-lg px-3 py-2 text-sm">
        <button class="bg-emerald-800 hover:bg-emerald-900 text-white px-4 py-2 rounded-lg text-sm font-semibold">
            Simpan Bobot
        </button>
    </form>

    <form method="POST" action="{{ route('harvests.store') }}" class="bg-white rounded-2xl border border-stone-200 p-5 space-y-2.5">
        @csrf
        <h3 class="font-bold text-stone-900">Input Hasil Panen</h3>
        <select name="livestock_record_id" required class="w-full border rounded-lg px-3 py-2 text-sm">
            @foreach($allLivestocks as $item)
                <option value="{{ $item->id }}">{{ $item->tag_code }} - {{ $item->name }}</option>
            @endforeach
        </select>
        <div class="grid grid-cols-3 gap-2">
            <input type="text" name="product_type" placeholder="Produk" required class="border rounded-lg px-2 py-2 text-sm">
            <input type="number" step="0.1" name="quantity" placeholder="Jumlah" min="0.1" required class="border rounded-lg px-2 py-2 text-sm">
            <input type="text" name="unit" placeholder="Satuan" required class="border rounded-lg px-2 py-2 text-sm">
        </div>
        <input type="date" name="harvest_date" value="{{ now()->toDateString() }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
        <button class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-lg text-sm font-semibold">
            Simpan Panen
        </button>
    </form>
</section>

<section class="bg-white rounded-2xl border border-stone-200 p-6 grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
    <div>
        <h4 class="font-bold text-stone-900 mb-2">Stok Pakan & Jadwal Terbaru</h4>
        <ul class="space-y-1.5">
            @foreach($feeds as $feed)
                <li class="flex justify-between border-b pb-1">
                    <span>{{ $feed->feed_name }}</span>
                    <strong>{{ $feed->stock_kg }} kg</strong>
                </li>
            @endforeach
            @foreach($schedules->take(3) as $sch)
                <li class="text-xs text-stone-600 border-b pb-1">
                    Jadwal: {{ $sch->scheduled_date }} • {{ $sch->livestockRecord->tag_code }} ({{ $sch->amount_kg }} kg)
                </li>
            @endforeach
        </ul>
    </div>

    <div>
        <h4 class="font-bold text-stone-900 mb-2">Vaksinasi & Bobot Berkala</h4>
        <ul class="space-y-1.5">
            @foreach($vaccinations->take(3) as $vac)
                <li class="border-b pb-1 text-xs">
                    Vaksin <strong>{{ $vac->vaccine_name }}</strong> • {{ $vac->livestockRecord->tag_code }} ({{ $vac->vaccination_date }})
                </li>
            @endforeach
            @foreach($weightLogs->take(3) as $wl)
                <li class="border-b pb-1 text-xs">
                    Bobot <strong>{{ $wl->average_weight_kg }} kg</strong> • {{ $wl->livestockRecord->tag_code }} ({{ $wl->recorded_date }})
                </li>
            @endforeach
        </ul>
    </div>

    <div>
        <h4 class="font-bold text-stone-900 mb-2">Hasil Panen Terbaru</h4>
        <ul class="space-y-1.5">
            @foreach($harvests->take(5) as $h)
                <li class="flex justify-between border-b pb-1">
                    <span>{{ $h->livestockRecord->tag_code }} ({{ $h->product_type }})</span>
                    <strong>{{ $h->quantity }} {{ $h->unit }}</strong>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endsection