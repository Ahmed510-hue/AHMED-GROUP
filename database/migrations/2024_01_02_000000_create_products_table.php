<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->enum('gender', ['Men', 'Women']);
            $table->enum('category', [
                'Trousers',
                'Buttoned Shirts',
                'T-Shirts',
                'Gentle Pants',
                'Casual Pants',
                'Casual Shoes',
                'Gentle Shoes',
                'Dresses',
                'Office Clothes',
                'Blouses',
                'Skirts',
                'Women Shoes',
                'Accessories'
            ]);
            $table->integer('stock')->default(0);
            $table->string('image')->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};
