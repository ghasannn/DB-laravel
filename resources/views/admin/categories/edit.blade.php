@extends('layouts.admin')
@section('title', 'Edit Kategori - Admin')
@section('page_title', 'Edit Kategori')
@section('page_subtitle', 'Perbarui nama kategori yang sudah ada.')

@section('content')
<div class="flex justify-center">
    <div class="w-full max-w-2xl">
        <div class="bg-white rounded-[2rem] p-10 shadow-sm border border-slate-100">

            <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-8">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">
                        Nama Kategori
                    </label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}"
                        class="w-full px-6 py-4 bg-slate-50 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 transition font-bold text-slate-800 @error('name') ring-2 ring-red-400 @enderror"
                        placeholder="Nama kategori..." required>
                    @error('name')
                        <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-slate-400 mt-2 italic">Slug akan diperbarui otomatis dari nama.</p>
                </div>

                <div class="mb-8">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">
                        Slug Saat Ini
                    </label>
                    <span class="text-sm font-mono bg-slate-100 text-slate-500 px-4 py-2 rounded-xl">
                        {{ $category->slug }}
                    </span>
                </div>

                <div class="flex justify-end items-center gap-4">
                    <a href="{{ route('admin.categories.index') }}"
                        class="text-slate-500 font-bold hover:text-slate-700 transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-10 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold shadow-lg shadow-indigo-100 active:scale-95 transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection