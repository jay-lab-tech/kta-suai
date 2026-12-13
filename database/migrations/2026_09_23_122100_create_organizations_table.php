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
    Schema::create('organizations', function (Blueprint $table) {
        $table->id();
        $table->string('jabatan'); // Misal: Ketua, Sekretaris, Bendahara
        $table->string('nama');
        $table->string('nik')->nullable();
        $table->string('foto')->nullable();
        $table->integer('urutan')->default(1); // Urutan tampil di bagan
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
