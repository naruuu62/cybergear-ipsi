<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $items = Keranjang::with('produk')
            ->where('customerID', Auth::id())
            ->get();

        $subtotal = $items->sum(fn($item) => $item->produk->harga * $item->jumlah);
        $ongkir   = $subtotal > 0 ? 12.00 : 0;
        $pajak    = round($subtotal * 0.07, 2);
        $total    = $subtotal + $ongkir + $pajak;

        return view('cart.index', compact('items', 'subtotal', 'ongkir', 'pajak', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,produkID',
            'jumlah'    => 'required|integer|min:1',
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        if ($produk->stok < $request->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        $existing = Keranjang::where('customerID', Auth::id())
            ->where('produkID', $produk->produkID)
            ->first();

        if ($existing) {
            $newJumlah = $existing->jumlah + $request->jumlah;

            if ($produk->stok < $request->jumlah) {
                return back()->with('error', 'Stok tidak mencukupi!');
            }

            $existing->update([
                'jumlah'      => $newJumlah,
                'total_harga' => $produk->harga * $newJumlah,
            ]);

        } else {
            Keranjang::create([
                'customerID'  => Auth::id(),
                'produkID'    => $produk->produkID,
                'nama_produk' => $produk->namaproduk,
                'jumlah'      => $request->jumlah,
                'total_harga' => $produk->harga * $request->jumlah,
            ]);
        }

        // 🔥 KURANGI STOK
        $produk->stok -= $request->jumlah;
        $produk->save();

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, Keranjang $keranjang)
    {
        if ($keranjang->customerID !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $produk = $keranjang->produk;

        $selisih = $request->jumlah - $keranjang->jumlah;

        // kalau nambah qty
        if ($selisih > 0 && $produk->stok < $selisih) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        // 🔥 adjust stok
        $produk->stok -= $selisih;
        $produk->save();

        $keranjang->update([
            'jumlah'      => $request->jumlah,
            'total_harga' => $produk->harga * $request->jumlah,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success'     => true,
                'total_harga' => $keranjang->total_harga,
            ]);
        }

        return back()->with('success', 'Jumlah diperbarui.');
    }

    public function destroy(Request $request, Keranjang $keranjang)
    {
        if ($keranjang->customerID !== Auth::id()) {
            abort(403);
        }

        $produk = $keranjang->produk;

        // 🔥 BALIKIN STOK
        $produk->stok += $keranjang->jumlah;
        $produk->save();

        $keranjang->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function clear()
    {
        $items = Keranjang::with('produk')
            ->where('customerID', Auth::id())
            ->get();

        foreach ($items as $item) {
            $item->produk->stok += $item->jumlah;
            $item->produk->save();
        }

        Keranjang::where('customerID', Auth::id())->delete();

        return redirect()->route('cart.index')
            ->with('success', 'Keranjang dikosongkan.');
    }

    public function checkout(Request $request)
    {
        $items = Keranjang::with('produk')
            ->where('customerID', Auth::id())
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang kosong!');
        }

        foreach ($items as $item) {
            if ($item->produk->stok < 0) {
                return redirect()->route('cart.index')
                    ->with('error', "Stok {$item->nama_produk} bermasalah!");
            }
        }

        // NOTE:
        // stok sudah berkurang sejak add to cart

        return redirect()->route('cart.index')
            ->with('success', 'Checkout berhasil (dummy).');
    }
}