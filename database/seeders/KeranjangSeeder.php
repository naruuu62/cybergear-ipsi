<?php

namespace Database\Seeders;

use App\Models\Keranjang;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;

class KeranjangSeeder extends Seeder
{
    /**
     * php artisan db:seed --class=KeranjangSeeder
     *
     * PENTING: Jalankan setelah ProdukSeeder dan UserSeeder sudah jalan,
     * karena seeder ini butuh data user dan produk yang sudah ada.
     *
     *   php artisan db:seed --class=ProdukSeeder
     *   php artisan db:seed --class=KeranjangSeeder
     */
    public function run(): void
    {
        // Ambil semua user yang ada (skip admin jika pakai role)
        // Sesuaikan kondisi where() dengan kolom role di tabel users kelompokmu
        $users = User::all();

        if ($users->isEmpty()) {
            $this->command->warn('⚠ Tidak ada user ditemukan. Jalankan UserSeeder dulu.');
            return;
        }

        $produkList = Produk::where('stok', '>', 0)->get();

        if ($produkList->isEmpty()) {
            $this->command->warn('⚠ Tidak ada produk tersedia. Jalankan ProdukSeeder dulu.');
            return;
        }

        // Hapus data keranjang lama agar tidak duplikat
        Keranjang::truncate();

        // Skenario keranjang per user
        // Ambil maksimal 3 user pertama untuk demo
        $demoUsers = $users->take(3);

        $scenarios = [

            // ── User 1: keranjang penuh, 3 item berbeda ──────────────
            [
                ['produkID' => 'PRD-001', 'jumlah' => 1],
                ['produkID' => 'PRD-005', 'jumlah' => 1],
                ['produkID' => 'PRD-013', 'jumlah' => 2],
            ],

            // ── User 2: keranjang dengan item mahal ──────────────────
            [
                ['produkID' => 'PRD-011', 'jumlah' => 1],
                ['produkID' => 'PRD-009', 'jumlah' => 1],
            ],

            // ── User 3: keranjang dengan banyak item kecil ───────────
            [
                ['produkID' => 'PRD-013', 'jumlah' => 3],
                ['produkID' => 'PRD-002', 'jumlah' => 1],
                ['produkID' => 'PRD-006', 'jumlah' => 1],
                ['produkID' => 'PRD-014', 'jumlah' => 1],
            ],

        ];

        $totalInserted = 0;

        foreach ($demoUsers as $index => $user) {
            $scenario = $scenarios[$index] ?? [];

            foreach ($scenario as $item) {
                $produk = $produkList->firstWhere('produkID', $item['produkID']);

                // Kalau produk tidak ditemukan (misal belum di-seed), skip
                if (!$produk) continue;

                // Pastikan jumlah tidak melebihi stok
                $jumlah = min($item['jumlah'], $produk->stok);

                Keranjang::create([
                    'customerID'  => $user->id,
                    'produkID'    => $produk->produkID,
                    'nama_produk' => $produk->namaproduk,
                    'jumlah'      => $jumlah,
                    'total_harga' => $produk->harga * $jumlah,
                ]);

                $totalInserted++;
            }

            $this->command->line("  → User [{$user->name}]: " . count($scenario) . " item ditambahkan.");
        }

        $this->command->info("✓ {$totalInserted} item keranjang berhasil di-seed.");
    }
}