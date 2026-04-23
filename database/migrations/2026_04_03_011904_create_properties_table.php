<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('name');
            $table->string('description');
            $table->string('type');
            $table->string('size');
            $table->string('location');
            $table->decimal('price', 8, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
