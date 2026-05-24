@extends('layouts.admin')
@section('title', 'Tambah Kategori - Admin')
@section('page_title', 'Tambah Kategori')
@section('page_subtitle', 'Tambahkan kategori baru untuk event.')

@section('content')
<div class="flex justify-center">
    <div class="w-full max-w-2xl">
        <div class="bg-white rounded-[2rem] p-10 shadow-sm border border-slate-100">

            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf

                <div class="mb-8">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">
                        Nama Kategori
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="w-full px-6 py-4 bg-slate-50 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 transition font-bold text-slate-800 @error('name') ring-2 ring-red-400 @enderror"
                        placeholder="Contoh: Seminar IT, Music Festival, Workshop..." required>
                    @error('name')
                        <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-slate-400 mt-2 italic">Slug akan dibuat otomatis dari nama yang dimasukkan.</p>
                </div>

                <div class="flex justify-end items-center gap-4">
                    <a href="{{ route('admin.categories.index') }}"
                        class="text-slate-500 font-bold hover:text-slate-700 transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-10 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold shadow-lg shadow-indigo-100 active:scale-95 transition">
                        Simpan Kategori
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection