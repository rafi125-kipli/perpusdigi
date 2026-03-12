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
        // Ubah dari 'peminjamans' menjadi 'peminjaman'
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->string('StatusPeminjaman')->default('Pending')->change();
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->string('StatusPeminjaman')->default('Dipinjam')->change();
        });
    }
};
