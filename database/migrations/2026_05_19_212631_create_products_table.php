<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->string('category')->default('clothing');
            $table->string('image');
            $table->integer('stock')->default(100);
            $table->boolean('is_featured')->default(false);
            $table->json('sizes')->nullable();   // ["S","M","L","XL","XXL"]
            $table->json('colors')->nullable();  // ["Black","White","Red"]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};