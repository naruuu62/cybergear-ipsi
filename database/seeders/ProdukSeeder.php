<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * php artisan db:seed --class=ProdukSeeder
     *
     * Data produk gaming lengkap sesuai tema CYBERGEAR.
     * Semua harga dalam Rupiah.
     */
    public function run(): void
    {
        $products = [

            // ── KEYBOARD ────────────────────────────────────────────
            [
                'produkID'   => 'PRD-001',
                'namaproduk' => 'Titan Mech V3 Mechanical Keyboard',
                'harga'      => 1150000,
                'stok'       => 30,
                'kategori'   => 'Keyboard',
                'deskripsi'  => 'Keyboard mekanikal full-size dengan switch Cherry MX Blue, RGB per-key sync, dan bodi aluminium brushed. Responsif dan tahan lama untuk sesi gaming maraton.',
                'foto'       => null,
            ],
            [
                'produkID'   => 'PRD-002',
                'namaproduk' => 'Phantom TKL RGB Keyboard',
                'harga'      => 850000,
                'stok'       => 25,
                'kategori'   => 'Keyboard',
                'deskripsi'  => 'Tenkeyless compact dengan switch Gateron Red linear, anti-ghosting 100%, dan efek RGB ripple. Desain minimalis tanpa numpad untuk lebih banyak ruang mouse.',
                'foto'       => null,
            ],
            [
                'produkID'   => 'PRD-003',
                'namaproduk' => 'Nova 60% Wireless Keyboard',
                'harga'      => 1350000,
                'stok'       => 15,
                'kategori'   => 'Keyboard',
                'deskripsi'  => 'Keyboard 60% wireless dual-mode (Bluetooth 5.0 + USB-C). Baterai 2000mAh tahan hingga 60 jam. Kompatibel Windows, macOS, iOS, dan Android.',
                'foto'       => null,
            ],
            [
                'produkID'   => 'PRD-004',
                'namaproduk' => 'Eclipse Tenkeyless Hot-Swap Keyboard',
                'harga'      => 1050000,
                'stok'       => 3,
                'kategori'   => 'Keyboard',
                'deskripsi'  => 'Hot-swap socket 5-pin kompatibel semua switch MX. Dilengkapi foam dampening layer untuk suara typing lebih senyap. PBT doubleshot keycaps.',
                'foto'       => null,
            ],

            // ── MOUSE ────────────────────────────────────────────────
            [
                'produkID'   => 'PRD-005',
                'namaproduk' => 'Cobalt Strike Optical Mouse',
                'harga'      => 550000,
                'stok'       => 40,
                'kategori'   => 'Mouse',
                'deskripsi'  => 'Mouse gaming dengan sensor optik 25.600 DPI, klik latensi 0.2ms, dan desain ambidextrous. Bodi carbon fiber texture ringan hanya 68g. Wireless 2.4GHz.',
                'foto'       => null,
            ],
            [
                'produkID'   => 'PRD-006',
                'namaproduk' => 'Apex Pro Wireless Gaming Mouse',
                'harga'      => 780000,
                'stok'       => 20,
                'kategori'   => 'Mouse',
                'deskripsi'  => 'Sensor HERO 25K generasi terbaru dengan polling rate 8000Hz. Baterai tahan 70 jam, pengisian cepat 15 menit untuk 3 jam bermain. PTFE feet pre-installed.',
                'foto'       => null,
            ],
            [
                'produkID'   => 'PRD-007',
                'namaproduk' => 'Shadow X Ultralight Mouse',
                'harga'      => 920000,
                'stok'       => 12,
                'kategori'   => 'Mouse',
                'deskripsi'  => 'Desain honeycomb ultralight 48g dengan sensor PixArt PAW3395. 6 tombol programmable, kabel paracord fleksibel, dan kaki PTFE 100% premium.',
                'foto'       => null,
            ],
            [
                'produkID'   => 'PRD-008',
                'namaproduk' => 'Recon Mini Ergonomic Mouse',
                'harga'      => 420000,
                'stok'       => 0,
                'kategori'   => 'Mouse',
                'deskripsi'  => 'Mouse ergonomis untuk tangan kanan dengan side grip texture. DPI adjustable 200-12.000, 7 tombol, kompatibel USB-A dan USB-C.',
                'foto'       => null,
            ],

            // ── HEADSET ──────────────────────────────────────────────
            [
                'produkID'   => 'PRD-009',
                'namaproduk' => 'Vortex 7.1 Surround Gaming Headset',
                'harga'      => 680000,
                'stok'       => 22,
                'kategori'   => 'Headset',
                'deskripsi'  => 'Headset gaming dengan virtual surround 7.1, driver 50mm neodymium, dan mikrofon noise-cancelling flip-up. Bantalan memory foam ultra-nyaman untuk gaming panjang.',
                'foto'       => null,
            ],
            [
                'produkID'   => 'PRD-010',
                'namaproduk' => 'Eclipse Wireless Headset Pro',
                'harga'      => 1250000,
                'stok'       => 10,
                'kategori'   => 'Headset',
                'deskripsi'  => 'Headset wireless low-latency 2.4GHz dengan baterai 30 jam. Certified Discord & TeamSpeak. Equalizer 10-band via software, headband aluminium adjustable.',
                'foto'       => null,
            ],

            // ── MONITOR ──────────────────────────────────────────────
            [
                'produkID'   => 'PRD-011',
                'namaproduk' => 'Nexus 27" 165Hz IPS Gaming Monitor',
                'harga'      => 3800000,
                'stok'       => 8,
                'kategori'   => 'Monitor',
                'deskripsi'  => 'Panel IPS 27 inci QHD (2560x1440) refresh rate 165Hz, response time 1ms (MPRT). AMD FreeSync Premium Pro & NVIDIA G-Sync Compatible. HDR400 certified.',
                'foto'       => null,
            ],
            [
                'produkID'   => 'PRD-012',
                'namaproduk' => 'UltraSync 34" Curved WQHD Monitor',
                'harga'      => 6500000,
                'stok'       => 4,
                'kategori'   => 'Monitor',
                'deskripsi'  => 'Layar curved ultra-wide 34" WQHD (3440x1440) dengan kurvatur 1500R. Refresh rate 144Hz, HDR600, cover warna DCI-P3 98%. Cocok untuk gaming dan creative work.',
                'foto'       => null,
            ],

            // ── MOUSEPAD ─────────────────────────────────────────────
            [
                'produkID'   => 'PRD-013',
                'namaproduk' => 'Stealth XL Extended Gaming Mousepad',
                'harga'      => 250000,
                'stok'       => 50,
                'kategori'   => 'Mousepad',
                'deskripsi'  => 'Extended mousepad 900x400mm menutup seluruh area desk. Permukaan micro-woven cloth, base karet anti-slip, dan pinggiran jahit presisi anti-fraying.',
                'foto'       => null,
            ],
            [
                'produkID'   => 'PRD-014',
                'namaproduk' => 'RGB Hardpad Speed Edition',
                'harga'      => 480000,
                'stok'       => 18,
                'kategori'   => 'Mousepad',
                'deskripsi'  => 'Hard mousepad dengan permukaan polimer halus untuk gerakan cepat. Dilengkapi border RGB 16.8 juta warna dengan 12 efek cahaya. USB powered.',
                'foto'       => null,
            ],

            // ── KURSI ────────────────────────────────────────────────
            [
                'produkID'   => 'PRD-015',
                'namaproduk' => 'ErgoForce Pro Gaming Chair',
                'harga'      => 3500000,
                'stok'       => 6,
                'kategori'   => 'Chair',
                'deskripsi'  => 'Kursi gaming ergonomis dengan lumbar support adjustable, headrest memory foam, armrest 4D, dan reclining 90-165 derajat. Material kulit PU premium, kapasitas 150kg.',
                'foto'       => null,
            ],

        ];

        foreach ($products as $data) {
            Produk::updateOrCreate(
                ['produkID' => $data['produkID']],
                $data
            );
        }

        $this->command->info('✓ ' . count($products) . ' produk berhasil di-seed.');
    }
}