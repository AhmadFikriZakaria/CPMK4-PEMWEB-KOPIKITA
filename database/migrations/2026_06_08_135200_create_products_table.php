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
            $table->decimal('price', 15, 2)->nullable();         
            $table->string('price_label')->nullable();              
            $table->text('description')->nullable();                
            $table->longText('content')->nullable();                
            $table->string('image')->nullable();                  
            $table->string('category')->nullable();                 
            $table->boolean('is_bestseller')->default(false);       
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
