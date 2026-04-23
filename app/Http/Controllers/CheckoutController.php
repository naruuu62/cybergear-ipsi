<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Pesanan;
use App\Models\PesananProduk;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * US-02: Tampilkan halaman checkout
     * Ambil item keranjang + hitung total untuk ditampilkan di sidebar.
     */
    public function index()
    {
        $items = Keranjang::with('produk')
            ->where('customerID', Auth::id())
            ->get();

        // Redirect ke cart kalau keranjang kosong
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong! Tambahkan produk dulu.');
        }

        $subtotal = $items->sum(fn($i) => $i->produk->harga * $i->jumlah);
        $ongkir   = 15000;
        $pajak    = round($subtotal * 0.07, 0);
        $total    = $subtotal + $ongkir + $pajak;

        // Pre-fill nama dari profil user
        $user = Auth::user();

        return view('checkout.index', compact(
            'items', 'subtotal', 'ongkir', 'pajak', 'total', 'user'
        ));
    }

    /**
     * US-02: Proses checkout → buat Pesanan
     * Validasi → cek stok → simpan Pesanan → kurangi stok → kosongkan keranjang
     */
    public function store(Request $request)
    {
        $request->validate([
            'shipping_nama'     => 'required|string|max:100',
            'shipping_alamat'   => 'required|string|max:255',
            'shipping_kota'     => 'required|string|max:100',
            'shipping_provinsi' => 'required|string|max:100',
            'shipping_kodepos'  => 'required|string|max:10',
            'shipping_telepon'  => 'nullable|string|max:20',
            'payment_method'    => 'required|in:credit_card,crypto,wallet',
            'promo_code'        => 'nullable|string|max:50',
        ]);

        $items = Keranjang::with('produk')
            ->where('customerID', Auth::id())
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang sudah kosong!');
        }

        // Validasi stok semua item sebelum proses
        foreach ($items as $item) {
            if (!$item->produk || $item->produk->stok < $item->jumlah) {
                return redirect()->route('cart.index')
                    ->with('error', "Stok produk \"{$item->nama_produk}\" tidak mencukupi. Silakan perbarui keranjang.");
            }
        }

        // Hitung harga
        $subtotal = $items->sum(fn($i) => $i->produk->harga * $i->jumlah);
        $ongkir   = 15000;
        $pajak    = round($subtotal * 0.07, 0);
        $diskon   = 0;

        // Promo code sederhana (bisa dikembangkan)
        if ($request->promo_code === 'CYBERGEAR10') {
            $diskon = round($subtotal * 0.1, 0);
        }

        $total = $subtotal + $ongkir + $pajak - $diskon;

        // Nama produk gabungan untuk field nama_produk (sesuai class diagram)
        $namaProdukGabungan = $items->pluck('nama_produk')->join(', ');

        // Bungkus semua operasi DB dalam transaksi agar atomic
        DB::beginTransaction();
        try {
            // 1. Buat record Pesanan
            $pesanan = Pesanan::create([
                'IDpesanan'         => Pesanan::generateID(),
                'customerID'        => Auth::id(),
                'nama_produk'       => $namaProdukGabungan,
                'subtotal'          => $subtotal,
                'ongkir'            => $ongkir,
                'pajak'             => $pajak,
                'diskon'            => $diskon,
                'total_harga'       => $total,
                'shipping_nama'     => $request->shipping_nama,
                'shipping_alamat'   => $request->shipping_alamat,
                'shipping_kota'     => $request->shipping_kota,
                'shipping_provinsi' => $request->shipping_provinsi,
                'shipping_kodepos'  => $request->shipping_kodepos,
                'shipping_telepon'  => $request->shipping_telepon,
                'payment_method'    => $request->payment_method,
                'promo_code'        => $request->promo_code,
                'status'            => 'pending',
            ]);

            // 2. Simpan detail item ke pivot table
            foreach ($items as $item) {
                PesananProduk::create([
                    'IDpesanan'     => $pesanan->IDpesanan,
                    'produkID'      => $item->produkID,
                    'nama_produk'   => $item->nama_produk,
                    'jumlah'        => $item->jumlah,
                    'harga_satuan'  => $item->produk->harga,
                    'subtotal_item' => $item->produk->harga * $item->jumlah,
                ]);

                // 3. Kurangi stok produk
                $item->produk->decrement('stok', $item->jumlah);
            }

            // 4. Kosongkan keranjang customer
            Keranjang::where('customerID', Auth::id())->delete();

            DB::commit();

        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->route('checkout.index')
                ->with('error', 'Terjadi kesalahan saat memproses pesanan. Coba lagi.');
        }

        return redirect()->route('checkout.success', $pesanan->IDpesanan)
            ->with('success', 'Pesanan berhasil dibuat!');
    }

    /**
     * Halaman konfirmasi sukses setelah order dibuat.
     */
    public function success(Pesanan $pesanan)
    {
        // Pastikan pesanan milik user yang login
        if ($pesanan->customerID !== Auth::id()) {
            abort(403);
        }

        $pesanan->load('items.produk');

        return view('checkout.success', compact('pesanan'));
    }
}