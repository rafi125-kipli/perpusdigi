<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id('PeminjamanID'); // Primary Key sesuai skema kamu
            
            // Kolom Foreign Key
            $table->unsignedBigInteger('UserID');
            $table->unsignedBigInteger('BukuID');
            
            // Kolom Data
            $table->date('TanggalPeminjaman');
            $table->date('TanggalPengembalian')->nullable();
            $table->string('StatusPeminjaman', 50);
            $table->integer('Denda')->default(0); // Tambahan fitur denda
            
            $table->timestamps();

            // PENTING: Referensikan ke UserID, bukan id
            $table->foreign('UserID')->references('UserID')->on('users')->onDelete('cascade');
            $table->foreign('BukuID')->references('BukuID')->on('buku')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};