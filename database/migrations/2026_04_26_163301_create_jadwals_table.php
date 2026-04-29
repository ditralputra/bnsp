<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kereta_id')->constrained()->cascadeOnDelete();
            $table->foreignId('asal_id')->constrained('stasiuns')->cascadeOnDelete();
            $table->foreignId('tujuan_id')->constrained('stasiuns')->cascadeOnDelete();

            $table->date('tanggal');
            $table->time('jam_berangkat');
            $table->time('jam_tiba');
            $table->integer('harga');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};