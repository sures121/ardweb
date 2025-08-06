<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMenuItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('menu_id');
            $table->integer('parent_id')->unsigned()->nullable();
            $table->string('custom_title')->nullable();
            $table->string('menu_link')->nullable();
            $table->text('custom_link')->nullable();
            $table->string('menu_class')->nullable();
            $table->string('menu_target')->nullable();
            $table->integer('menu_order')->nullable();
            $table->string('link_type')->nullable();
            $table->string('dbname')->nullable();
            $table->string('menu_title')->nullable();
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
        Schema::dropIfExists('menu_items');
    }
}
