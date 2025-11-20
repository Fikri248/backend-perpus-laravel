<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition()
    {
        $title = $this->faker->sentence(3);
        return [
            'judul' => $title,
            'pengarang' => $this->faker->name(),
            'penerbit' => $this->faker->company(),
            'tahun_terbit' => (int) $this->faker->year(),
            'jumlah_halaman' => $this->faker->numberBetween(50, 800),
            'kategori' => $this->faker->randomElement(['Fiksi', 'Non-Fiksi', 'Komik', 'Teknologi', 'Bisnis']),
            'isbn' => $this->faker->unique()->isbn13(),
            'status' => $this->faker->randomElement(['Tersedia', 'Dipinjam']),
        ];
    }
}
