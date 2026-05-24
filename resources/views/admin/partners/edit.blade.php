@extends('layouts.admin')

@section('title', 'Edit Partner')

@section('content')
<div class="mb-5">
    <h2 class="text-3xl font-bold text-gray-900">Edit Partner</h2>
    <p class="text-gray-500">Perbarui data mitra kerjasama.</p>
</div>

<div class="flex justify-center">
    <div class="w-full max-w-4xl">
        <div class="bg-white rounded-[2rem] p-10 shadow-sm border border-gray-50">
            <form action="{{ route('admin.partners.update', $partner) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Nama Partner --}}
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 uppercase mb-2 tracking-wide">Nama Partner</label>
                    <input type="text" name="name" value="{{ old('name', $partner->name) }}"
                        class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none transition @error('name') ring-2 ring-red-400 @enderror"
                        placeholder="Masukkan nama pihak partner" required>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- URL Logo --}}
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 uppercase mb-2 tracking-wide">URL Logo (Eksternal)</label>
                    <input type="url" name="logo_url" value="{{ old('logo_url', $partner->logo_url) }}"
                        class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none transition @error('logo_url') ring-2 ring-red-400 @enderror"
                        placeholder="https://example.com/logo.png" required>
                    @error('logo_url')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-400 text-xs mt-2 italic">Contoh: https://placehold.co/200x200</p>
                </div>

                {{-- Preview Logo --}}
                @if($partner->logo_url)
                <div class="mb-10">
                    <label class="block text-sm font-bold text-gray-700 uppercase mb-2 tracking-wide">Preview Logo Saat Ini</label>
                    <img src="{{ $partner->logo_url }}" alt="Logo" class="rounded-xl" style="height:80px; object-fit:contain;">
                </div>
                @endif

                <div class="flex justify-end items-center gap-6">
                    <a href="{{ route('admin.partners.index') }}"
                        class="text-gray-500 font-bold hover:text-gray-700 no-underline transition">Batal</a>
                    <button type="submit"
                        class="px-10 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold transition shadow-lg shadow-indigo-200">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
