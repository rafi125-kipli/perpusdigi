<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id('UserID'); 
            $table->string('Username', 255)->unique();
            $table->string('Password', 255);
            $table->string('Email', 255)->unique();
            $table->string('NamaLengkap', 255);
            $table->text('Alamat');
            $table->enum('role', ['admin', 'petugas', 'peminjam']);
            $table->boolean('is_verified')->default(false); 
            
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};