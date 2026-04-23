<?php

namespace Database\Factories;

use App\Models\Produk;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProdukFactory extends Factory
{
    protected $model = Produk::class;

    // Data produk gaming yang realistis
    private static array $products = [
        ['kategori' => 'Keyboard',  'nama' => 'Titan Mech V3 Mechanical Keyboard',   'min' => 850000,  'max' => 1200000],
        ['kategori' => 'Keyboard',  'nama' => 'Phantom TKL RGB Keyboard',             'min' => 650000,  'max' => 950000 ],
        ['kategori' => 'Keyboard',  'nama' => 'Nova 60% Wireless Keyboard',           'min' => 950000,  'max' => 1500000],
        ['kategori' => 'Mouse',     'nama' => 'Cobalt Strike Optical Mouse',          'min' => 350000,  'max' => 650000 ],
        ['kategori' => 'Mouse',     'nama' => 'Apex Pro Wireless Gaming Mouse',       'min' => 550000,  'max' => 850000 ],
        ['kategori' => 'Mouse',     'nama' => 'Shadow X Ultralight Mouse',            'min' => 750000,  'max' => 1100000],
        ['kategori' => 'Headset',   'nama' => 'Vortex 7.1 Surround Gaming Headset',  'min' => 450000,  'max' => 850000 ],
        ['kategori' => 'Headset',   'nama' => 'Eclipse Wireless Headset',             'min' => 850000,  'max' => 1400000],
        ['kategori' => 'Monitor',   'nama' => 'Nexus 27" 165Hz IPS Gaming Monitor',  'min' => 3200000, 'max' => 4500000],
        ['kategori' => 'Monitor',   'nama' => 'UltraSync 34" Curved WQHD Monitor',   'min' => 5500000, 'max' => 7200000],
        ['kategori' => 'Mousepad',  'nama' => 'Stealth XL Extended Gaming Mousepad', 'min' => 180000,  'max' => 350000 ],
        ['kategori' => 'Chair',     'nama' => 'ErgoForce Pro Gaming Chair',           'min' => 2800000, 'max' => 4200000],
    ];

    private static int $counter = 0;

    public function definition(): array
    {
        $i       = self::$counter % count(self::$products);
        $product = self::$products[$i];
        self::$counter++;

        $id = 'PRD-' . str_pad(self::$counter, 3, '0', STR_PAD_LEFT);

        return [
            'produkID'   => $id,
            'namaproduk' => $product['nama'],
            'harga'      => $this->faker->numberBetween($product['min'], $product['max']),
            'stok'       => $this->faker->numberBetween(5, 50),
            'foto'       => null, // isi dengan path nyata saat production
            'deskripsi'  => $this->faker->sentence(12),
            'kategori'   => $product['kategori'],
        ];
    }

    /** State: produk habis stok */
    public function habis(): static
    {
        return $this->state(['stok' => 0]);
    }

    /** State: stok menipis */
    public function hampirHabis(): static
    {
        return $this->state(['stok' => $this->faker->numberBetween(1, 4)]);
    }
}