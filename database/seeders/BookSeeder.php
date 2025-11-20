<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::factory()->count(30)->create();

        DB::table('books')->update([
            'status' => 'Tersedia',
            'borrowed_by' => null,
            'borrowed_at' => null,
        ]);
    }
}
