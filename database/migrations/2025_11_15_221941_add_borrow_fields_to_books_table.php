<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('borrowed_by')->nullable()->after('status');
            $table->timestamp('borrowed_at')->nullable()->after('borrowed_by');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['borrowed_by', 'borrowed_at']);
        });
    }
};
