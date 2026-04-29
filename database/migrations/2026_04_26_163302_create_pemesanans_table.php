<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking');

            $table->foreignId('jadwal_id')->constrained()->cascadeOnDelete();
            $table->foreignId('penumpang_id')->constrained()->cascadeOnDelete();

            $table->date('tanggal_pesan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
