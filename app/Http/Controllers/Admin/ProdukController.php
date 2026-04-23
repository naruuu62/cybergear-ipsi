<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    //     $this->middleware('admin');
    // }

    public function index()
    {
        $produks = Produk::latest()->paginate(10);
        return view('admin.produk.index', compact('produks'));
    }

    public function create()
    {
        return view('admin.produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'namaproduk' => 'required|string|max:255',
            'kategori'   => 'nullable|string|max:100',
            'harga'      => 'required|numeric|min:0',
            'stok'       => 'required|integer|min:0',
            'deskripsi'  => 'nullable|string',
            'foto'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Generate produkID otomatis (PRD-XXX)
        $lastProduct = Produk::orderBy('produkID', 'desc')->first();
        $lastNumber = $lastProduct ? (int) substr($lastProduct->produkID, 4) : 0;
        $newNumber = $lastNumber + 1;
        $produkID = 'PRD-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        $data = $request->only(['namaproduk', 'kategori', 'harga', 'stok', 'deskripsi']);
        $data['produkID'] = $produkID;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('produk', 'public');
        }

        Produk::create($data);
        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('admin.produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'namaproduk' => 'required|string|max:255',
            'kategori'   => 'nullable|string|max:100',
            'harga'      => 'required|numeric|min:0',
            'stok'       => 'required|integer|min:0',
            'deskripsi'  => 'nullable|string',
            'foto'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['namaproduk', 'kategori', 'harga', 'stok', 'deskripsi']);

        if ($request->hasFile('foto')) {
            if ($produk->foto && Storage::disk('public')->exists($produk->foto)) {
                Storage::disk('public')->delete($produk->foto);
            }
            $data['foto'] = $request->file('foto')->store('produk', 'public');
        }

        $produk->update($data);
        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        if ($produk->foto && Storage::disk('public')->exists($produk->foto)) {
            Storage::disk('public')->delete($produk->foto);
        }
        $produk->delete();
        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}