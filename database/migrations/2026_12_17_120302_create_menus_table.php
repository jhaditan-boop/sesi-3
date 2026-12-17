<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id(); // BIGINT, Primary Key, Auto Increment
            $table->string('nama', 255); // VARCHAR(255)
            $table->string('kategori', 100); // VARCHAR(100)
            $table->integer('harga'); // INTEGER
            $table->boolean('tersedia')->default(true); // BOOLEAN
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
