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
        Schema::create('gowns', function (Blueprint $table) {
            $table->id();
            $table->string('gown_name');
            $table->string('category'); // Graduation, Wedding, Ball Gown, etc.
            $table->string('size'); // S, M, L, XL
            $table->string('color');
            $table->decimal('rental_price', 10, 2);
            $table->integer('quantity');
            $table->string('status')->default('Available'); // Available, Rented, Maintenance
            $table->string('image_path')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gowns');
    }
};
