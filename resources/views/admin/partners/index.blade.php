@extends('layouts.admin')

@section('title', 'Kelola Partner')

@section('content')
{{-- Header Halaman --}}
<div class="flex justify-between items-center w-full mb-10">
    <div>
        <h2 class="text-3xl font-bold text-gray-900">Kelola Partner</h2>
        <p class="text-gray-500 mt-1">Buat dan atur mitra kerjasama Anda di sini.</p>
    </div>

    <div>
        <a href="{{ route('partners.create') }}" class="inline-block px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold transition shadow-md no-underline">
            + Tambah Partner Baru
        </a>
    </div>
</div>

{{-- Card Utama --}}
<div class="card" style="border-radius: 20px; border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
    <div class="card-body p-0">
        @if(session('success'))
            <div class="alert alert-success m-3" style="border-radius: 12px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table align-middle" style="margin-bottom: 0;">
                <thead class="text-muted text-uppercase small font-weight-bold" style="background-color: #f8fafc;">
                    <tr>
                        <th class="border-0 px-4 py-3">No</th>
                        <th class="border-0 py-3">Poster</th>
                        <th class="border-0 py-3">Partner</th>
                        <th class="border-0 py-3">URL / Link</th>
                        <th class="border-0 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($partners as $partner)
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td class="px-4 text-muted font-weight-bold">{{ $loop->iteration }}</td>
                        <td class="py-3">
                            <div style="width: 80px; height: 100px; background-color: #e2e8f0; border-radius: 12px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                @if($partner->logo_url)
                                    <img src="{{ $partner->logo_url }}" alt="Logo" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <span class="text-muted small">16 x 20</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-3">
                            <div class="font-weight-bold" style="color: #2d3748; font-size: 1.1rem;">{{ $partner->name }}</div>
                            <div class="text-muted small">Mitra • {{ $partner->created_at->format('Y-m-d H:i:s') }}</div>
                        </td>
                        <td class="py-3">
                            <span class="font-weight-bold" style="color: #4f46e5;">Link Logo</span>
                            <div class="text-muted small">{{ Str::limit($partner->logo_url, 30) }}</div>
                        </td>
                        <td class="py-3 text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="#" class="btn btn-light btn-sm text-indigo-600 rounded-lg shadow-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="#" class="btn btn-light btn-sm text-danger rounded-lg shadow-sm">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection