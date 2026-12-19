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
    Schema::create('timelines', function (Blueprint $table) {
        $table->id();
        $table->string('waktu');
        $table->string('judul');
        $table->text('deskripsi');
        $table->enum('posisi', ['left', 'right'])->default('left');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timelines');
    }
};
