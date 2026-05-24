@extends('layouts.admin')
@section('title', 'Laporan Transaksi - Admin')
@section('page_title', 'Laporan Transaksi')
@section('page_subtitle', 'Pantau arus kas dan penjualan tiket Anda.')

@section('content')

{{-- Alert --}}
@if(session('success'))
    <div class="alert alert-success mb-4" style="border-radius: 12px;">{{ session('success') }}</div>
@endif

{{-- Kartu Statistik --}}
<div class="row g-4 mb-8">
    <div class="col-md-4">
        <div class="bg-white rounded-[1.5rem] p-6 shadow-sm border border-gray-50">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Total Pendapatan</p>
            <p class="text-2xl font-black text-gray-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-green-500 mt-1">dari transaksi sukses</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bg-white rounded-[1.5rem] p-6 shadow-sm border border-gray-50">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Transaksi Sukses</p>
            <p class="text-2xl font-black text-gray-900">{{ $totalSuccess }}</p>
            <p class="text-xs text-green-500 mt-1">transaksi selesai</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bg-white rounded-[1.5rem] p-6 shadow-sm border border-gray-50">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Menunggu Pembayaran</p>
            <p class="text-2xl font-black text-gray-900">{{ $totalPending }}</p>
            <p class="text-xs text-orange-500 mt-1">transaksi pending</p>
        </div>
    </div>
</div>

{{-- Tabel Transaksi --}}
<div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">

    {{-- Filter & Pencarian --}}
    <div class="px-8 py-6 bg-slate-50/50 border-b flex flex-wrap gap-4 items-center">
        <form method="GET" action="{{ route('admin.transactions.index') }}" class="flex flex-wrap gap-3 w-full">
            <div class="flex-1 min-w-[280px] flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari Order ID, Nama, atau Email..."
                    class="flex-1 px-5 py-3 rounded-xl border-slate-200 border bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition text-sm font-medium">
            </div>
            <div class="flex gap-2">
                <select name="status"
                    class="px-5 py-3 rounded-xl border-slate-200 border bg-white outline-none text-sm font-bold">
                    <option value="all" {{ request('status') == 'all' || !request('status') ? 'selected' : '' }}>Semua Status</option>
                    <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>Success</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                    <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
                <button type="submit"
                    class="px-5 py-3 bg-indigo-600 text-white rounded-xl text-sm font-bold hover:bg-indigo-700 transition">
                    Cari
                </button>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.transactions.index') }}"
                        class="px-5 py-3 border border-slate-200 rounded-xl text-sm font-bold text-slate-600 hover:bg-white transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                <tr>
                    <th class="px-8 py-4">Order ID</th>
                    <th class="px-8 py-4">Detail Pembeli</th>
                    <th class="px-8 py-4">Event</th>
                    <th class="px-8 py-4">Tgl Transaksi</th>
                    <th class="px-8 py-4">Status</th>
                    <th class="px-8 py-4 text-right">Total Tagihan</th>
                    <th class="px-8 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y border-t">
                @forelse($transactions as $trx)
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="px-8 py-6">
                        <span class="font-mono font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-lg text-sm">
                            #{{ $trx->order_id }}
                        </span>
                    </td>
                    <td class="px-8 py-6">
                        <p class="font-bold text-slate-800">{{ $trx->customer_name }}</p>
                        <p class="text-xs text-slate-500">{{ $trx->customer_email }}</p>
                        <p class="text-xs text-slate-400">{{ $trx->customer_phone }}</p>
                    </td>
                    <td class="px-8 py-6">
                        <p class="font-medium text-slate-700">{{ $trx->event->title ?? '-' }}</p>
                    </td>
                    <td class="px-8 py-6 text-sm text-slate-500">
                        {{ $trx->created_at->format('d M Y, H:i') }}
                    </td>
                    <td class="px-8 py-6">
                        @php
                            $statusClass = match(strtolower($trx->status)) {
                                'success'  => 'bg-green-100 text-green-700 ring-green-200',
                                'pending'  => 'bg-orange-100 text-orange-700 ring-orange-200',
                                'expired'  => 'bg-slate-100 text-slate-600 ring-slate-200',
                                'failed'   => 'bg-red-100 text-red-700 ring-red-200',
                                default    => 'bg-gray-100 text-gray-600 ring-gray-200',
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-lg text-xs font-bold uppercase ring-1 {{ $statusClass }}">
                            {{ $trx->status }}
                        </span>
                    </td>
                    <td class="px-8 py-6 text-right font-black text-slate-900">
                        Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                    </td>
                    <td class="px-8 py-6 text-center">
                        {{-- Form ubah status --}}
                        <form action="{{ route('admin.transactions.updateStatus', $trx) }}" method="POST"
                            class="d-inline">
                            @csrf
                            @method('PATCH')
                            <select name="status" onchange="this.form.submit()"
                                class="px-3 py-2 text-xs rounded-xl border border-slate-200 outline-none font-bold bg-white">
                                <option value="pending"  {{ strtolower($trx->status) == 'pending'  ? 'selected' : '' }}>Pending</option>
                                <option value="success"  {{ strtolower($trx->status) == 'success'  ? 'selected' : '' }}>Success</option>
                                <option value="expired"  {{ strtolower($trx->status) == 'expired'  ? 'selected' : '' }}>Expired</option>
                                <option value="failed"   {{ strtolower($trx->status) == 'failed'   ? 'selected' : '' }}>Failed</option>
                            </select>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-8 py-12 text-center text-slate-400 font-medium">
                        Tidak ada transaksi yang ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Footer Paginasi --}}
    <div class="px-8 py-6 bg-slate-50/50 border-t flex justify-between items-center">
        <p class="text-sm text-slate-500 font-medium">
            Menampilkan {{ $transactions->firstItem() ?? 0 }}–{{ $transactions->lastItem() ?? 0 }}
            dari {{ $transactions->total() }} transaksi
        </p>
        <div>
            {{ $transactions->links() }}
        </div>
    </div>
</div>

@endsection
