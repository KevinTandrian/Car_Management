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
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
             $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('mobil_id')->constrained('mobil')->onDelete('cascade');
        $table->foreignId('supir_id')->constrained('supir')->onDelete('cascade');
        $table->text('tujuan');
        $table->date('tanggal_keluar');
        $table->time('jam_keluar');
        $table->date('tanggal_kembali')->nullable();
        $table->time('jam_kembali')->nullable();
        $table->string('foto_pengembalian')->nullable();
        $table->enum('status', ['dipakai', 'dikembalikan'])->default('dipakai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
