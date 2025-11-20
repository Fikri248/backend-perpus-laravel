<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('books')->update([
            'status' => 'Tersedia',
            'borrowed_by' => null,
            'borrowed_at' => null,
        ]);
    }

    public function down(): void
    {
        //
    }
};
