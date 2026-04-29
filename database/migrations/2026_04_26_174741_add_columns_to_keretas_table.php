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
        Schema::table('keretas', function (Blueprint $table) {
            $table->string('nama_kereta')->after('id');
            $table->string('nomor_kereta')->unique()->after('nama_kereta');
            $table->enum('kelas', ['Eksekutif', 'Bisnis', 'Ekonomi'])->after('nomor_kereta');
            $table->integer('kapasitas')->after('kelas');
        });
    }

    public function down(): void
    {
        Schema::table('keretas', function (Blueprint $table) {
            $table->dropColumn(['nama_kereta', 'nomor_kereta', 'kelas', 'kapasitas']);
        });
    }
};
