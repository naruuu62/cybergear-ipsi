<?php

namespace App\Http\Controllers;

use App\Models\UlasanProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index($produkID)
    {
        $ulasan = UlasanProduk::where('produkID', $produkID)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => $ulasan
        ]);
    }

    public function showPage($produkID)
    {
        $produk = \App\Models\Produk::where('produkID', $produkID)->firstOrFail();

        $ulasan = UlasanProduk::where('produkID', $produkID)
            ->orderBy('created_at', 'desc')
            ->get();

        $pesanan = \App\Models\Pesanan::where('customerID', Auth::id())->first();

        $pendingReviews = collect([]);

        return view('ulasan.index', compact('produk', 'ulasan', 'pendingReviews', 'pesanan'));
    }

    public function store(Request $request, $produkID)
    {
        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('ulasan_foto', 'public');
        }

        UlasanProduk::create([
            'IDpesanan'  => $request->IDpesanan ?? 'N/A',
            'customerID' => Auth::id(),
            'nama'       => Auth::user()->name,
            'namaproduk' => $request->namaproduk,
            'isi_ulasan' => $request->isi_ulasan,
            'rating'     => $request->rating,
            'foto'       => $fotoPath,
            'produkID'   => $produkID,
        ]);

        return redirect()->route('reviews.show', $produkID)
            ->with('success', 'Ulasan berhasil ditambahkan!');
    }
}