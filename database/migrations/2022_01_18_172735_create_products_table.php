<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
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
            $table->string('title')->nullable();
            $table->string('permalink')->unique();
            $table->boolean('is_featured')->default(false);
            $table->boolean('new_product')->default(false);
            $table->string('product_colors')->nullable();
            $table->string('product_available', 100)->nullable();
            $table->string('product_code', 100)->nullable();
            $table->integer('price')->nullable();
            $table->integer('discount')->nullable();
            $table->timestamp('date_of_expiry')->nullable();
            $table->string('stock')->nullable();
            $table->integer('category')->nullable();
            $table->integer('brand_id')->nullable();
            $table->text('description')->nullable();
            $table->integer('image')->nullable();
            $table->string('gallery')->nullable();
            $table->integer('order')->default(0);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keyword')->nullable();
            $table->string('meta_robot')->nullable();
            $table->boolean('status')->default(true);
            $table->softDeletes();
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
}
