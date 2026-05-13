<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::all();
        return view('admin.partners.index', compact('partners'));
    }

    // 1. Fungsi untuk menampilkan form
    public function create()
    {
        return view('admin.partners.create');
    }

    // 2. Fungsi untuk menyimpan data ke database
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'logo_url' => 'required|url',
        ]);

        // Simpan data ke database
        Partner::create([
            'name' => $request->name,
            'logo_url' => $request->logo_url,
        ]);

        // 3. Redirect kembali ke halaman daftar dengan pesan sukses
        return redirect()->route('partners.index')->with('success', 'Partner berhasil ditambahkan!');
    }
}