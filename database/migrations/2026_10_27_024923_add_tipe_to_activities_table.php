<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::table('activities', function (Blueprint $table) {
        $table->enum('tipe', ['agenda', 'artikel'])->default('agenda')->after('judul');
        $table->string('status')->default('Mendatang')->after('tipe'); // Mendatang / Selesai
    });
}

public function down(): void
{
    Schema::table('activities', function (Blueprint $table) {
        $table->dropColumn(['tipe', 'status']);
    });
}
};
