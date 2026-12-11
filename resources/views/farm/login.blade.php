@extends('layouts.farm')

@section('title', "Login — Reyza's Farm")

@section('content')
<div class="max-w-md mx-auto bg-white border border-stone-200 rounded-2xl shadow-sm p-8">
    <div class="text-center mb-6">
        <h2 class="text-2xl font-extrabold text-emerald-950">Masuk ke Reyza's Farm</h2>
        <p class="text-sm text-stone-600 mt-1">Kelola kandang, ternak, stok pakan, vaksinasi & panen</p>
    </div>

    <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', 'admin@reyzasfarm.id') }}" required
                   class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Password</label>
            <input type="password" name="password" value="password123" required
                   class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
        </div>
        <button type="submit" class="w-full bg-emerald-800 hover:bg-emerald-900 text-white font-semibold py-2.5 rounded-lg text-sm">
            Masuk Aplikasi
        </button>
    </form>

    <div class="mt-5 pt-4 border-t border-stone-200 text-xs text-stone-600 space-y-1">
        <p><strong>Admin:</strong> <code>admin@reyzasfarm.id</code> / <code>password123</code></p>
        <p><strong>Peternak (Staff):</strong> <code>peternak@reyzasfarm.id</code> / <code>password123</code></p>
    </div>
</div>
@endsection