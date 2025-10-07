<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            // Clave Primaria (PK): id_product (bigint) [cite: 1, 16, 18]
            // El método id() de Laravel crea un BIGINT autoincremental
            $table->id('id_product'); 

            // Campos de datos
            $table->string('product_name', 255)->unique(); // varchar [cite: 1, 17, 18]
            $table->text('product_description')->nullable(); // text [cite: 1, 24, 25]
            $table->double('product_price')->default(0.00); // double [cite: 1, 28, 29]
            $table->integer('product_stock')->unsigned()->default(0); // integer [cite: 1, 32, 33]
            $table->boolean('product_status')->default(true); // boolean [cite: 1, 36, 37]

            // Columnas de tiempo automáticas para created_at y updated_at
            $table->timestamps(); 
        });
    }
    // ...
};
