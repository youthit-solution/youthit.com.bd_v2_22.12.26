<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCctvbuilderCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cctvbuilder_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->string('component_name');
            $table->string('slug');
            $table->integer('category_id');
            $table->integer('subcategory_id')->nullable();
            $table->string('image')->nullable();
            $table->integer('type')->nullable();
            $table->integer('status')->nullable();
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
        Schema::dropIfExists('cctvbuilder_categories');
    }
}
