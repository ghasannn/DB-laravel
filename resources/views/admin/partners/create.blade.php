@extends('layouts.admin')

@section('title', 'Tambah Partner Baru')

@section('content')
<div class="mb-5">
    <h2 class="text-3xl font-bold text-gray-900">Tambah Partner Baru</h2>
    <p class="text-gray-500">Masukkan detail mitra baru yang akan didaftarkan.</p>
</div>

<div class="flex justify-center">
    <div class="w-full max-w-4xl">
        <div class="bg-white rounded-[2rem] p-10 shadow-sm border border-gray-50">
            <form action="{{ route('partners.store') }}" method="POST">
                @csrf
                
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 uppercase mb-2 tracking-wide">Nama Partner</label>
                    <input type="text" name="name" 
                        class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none transition" 
                        placeholder="Masukkan nama pihak partner" required>
                </div>

                <div class="mb-10">
                    <label class="block text-sm font-bold text-gray-700 uppercase mb-2 tracking-wide">URL Logo (Eksternal)</label>
                    <input type="url" name="logo_url" 
                        class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none transition" 
                        placeholder="https://example.com/logo.png" required>
                    <p class="text-gray-400 text-xs mt-2 italic">Contoh: https://placehold.co/200x200</p>
                </div>

                <div class="flex justify-end items-center gap-6">
                    <a href="{{ route('partners.index') }}" class="text-gray-500 font-bold hover:text-gray-700 no-underline transition">Batal</a>
                    <button type="submit" 
                        class="px-10 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold transition shadow-lg shadow-indigo-200">
                        Simpan Partner
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection