@extends('layouts.admin')
@section('title', 'Kelola Partner - Admin')
@section('page_title', 'Kelola Partner')
@section('page_subtitle', 'Buat dan atur mitra kerjasama Anda di sini.')

@section('content')

{{-- Header --}}
<div class="flex justify-between items-center mb-4">
    {{-- Search Bar --}}
    <form method="GET" action="{{ route('admin.partners.index') }}" class="flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari nama partner..."
            class="px-5 py-3 bg-white border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-400 transition text-sm font-medium w-72">
        <button type="submit"
            class="px-5 py-3 bg-indigo-600 text-white rounded-2xl text-sm font-bold hover:bg-indigo-700 transition">
            Cari
        </button>
        @if(request('search'))
            <a href="{{ route('admin.partners.index') }}"
                class="px-5 py-3 border border-slate-200 bg-white rounded-2xl text-sm font-bold text-slate-500 hover:bg-slate-50 transition">
                Reset
            </a>
        @endif
    </form>

    <a href="{{ route('admin.partners.create') }}"
        class="inline-block px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 active:scale-95 transition">
        + Tambah Partner Baru
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 px-6 py-4 rounded-2xl mb-4 font-bold text-sm">
        ✓ {{ session('success') }}
    </div>
@endif

{{-- Info hasil pencarian --}}
@if(request('search'))
    <p class="text-sm text-slate-500 mb-4">
        Menampilkan hasil pencarian untuk
        <span class="font-bold text-indigo-600">"{{ request('search') }}"</span>
        — {{ $partners->total() }} data ditemukan.
    </p>
@endif

<div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                <tr>
                    <th class="px-8 py-4 w-16">No</th>
                    <th class="px-8 py-4">Logo</th>
                    <th class="px-8 py-4">Partner</th>
                    <th class="px-8 py-4">URL Logo</th>
                    <th class="px-8 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y border-t">
                @forelse($partners as $index => $partner)
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="px-8 py-6 font-bold text-slate-400">{{ $partners->firstItem() + $index }}</td>
                    <td class="px-8 py-6">
                        <img src="{{ $partner->logo_url }}"
                            alt="Logo {{ $partner->name }}"
                            class="w-16 h-20 rounded-xl object-contain shadow-sm bg-slate-100"
                            onerror="this.src='https://placehold.co/64x80?text=No+Logo'">
                    </td>
                    <td class="px-8 py-6">
                        <p class="font-black text-slate-800">{{ $partner->name }}</p>
                        <p class="text-xs text-slate-400">Mitra • {{ $partner->created_at->format('d M Y') }}</p>
                    </td>
                    <td class="px-8 py-6">
                        <p class="text-xs text-slate-500 max-w-xs break-all">{{ Str::limit($partner->logo_url, 50) }}</p>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.partners.edit', $partner->id) }}"
                                class="p-2.5 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            <form action="{{ route('admin.partners.destroy', $partner->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus partner ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="p-2.5 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-10 text-center text-slate-400 font-medium">
                        @if(request('search'))
                            Tidak ada partner dengan nama <span class="font-bold">"{{ request('search') }}"</span>.
                        @else
                            Belum ada partner yang ditambahkan.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-8 py-6 bg-slate-50/50 border-t">
        {{ $partners->links() }}
    </div>
</div>

@endsection