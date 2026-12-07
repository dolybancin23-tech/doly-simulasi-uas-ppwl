<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Buku;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 13; $i++ ) {
            Buku::create([
                'judul'         => fake()->sentence(3),
                'penulis'       => fake()->name(),
                'kategori'      => fake()->randomElement([
                    'Agama',
                    'Sains',
                    'Sejarah',
                    'Novel'
                ]),
                'harga'         => fake()->numberBetween(50000, 200000),
                'tgl_terbit'    => fake()->date(),
                'cover'         => null,
            ]);
        }
    }
}
