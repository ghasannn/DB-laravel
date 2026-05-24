<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use App\Models\Partner;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil semua kategori untuk filter tab
        $categories = Category::all();

        // 2. Ambil semua partner untuk ditampilkan di homepage
        $partners = Partner::all();

        // 3. Query event yang belum lewat, urutkan terdekat
        $query = Event::with('category')
            ->where('date', '>=', now())
            ->orderBy('date', 'asc');

        // 4. Filter berdasarkan kategori jika ada parameter ?category=...
        if ($request->has('category') && $request->category != '') {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // 5. Eksekusi dan kirim ke view
        $events = $query->get();

        return view('welcome', compact('events', 'categories', 'partners'));
    }
}