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
        Schema::create('ecommerce_products', function (Blueprint $table) {
            $table->id(); 
            $table->string('product_code')->unique(); 
            $table->string('name'); 
            $table->text('description')->nullable(); 
            $table->decimal('price', 10, 2); 
            $table->decimal('cost_price', 10, 2); 
            $table->integer('stock_quantity'); 
            $table->string('category'); 
            $table->string('brand')->nullable(); 
            $table->decimal('weight', 8, 2)->nullable(); 
            $table->string('color')->nullable(); 
            $table->boolean('is_active')->default(true); 
            $table->string('image_url')->nullable(); 
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ecommerce_products');
    }
};
