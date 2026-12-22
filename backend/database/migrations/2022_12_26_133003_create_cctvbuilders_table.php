<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCctvbuildersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cctvbuilders', function (Blueprint $table) {
            $table->id();
            $table->integer('component_id');
            $table->integer('product_id');
            $table->string('customer_id');
            $table->string('product_size')->nullable();
            $table->string('product_color')->nullable();
            $table->string('quantity');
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
        Schema::dropIfExists('cctvbuilders');
    }
}
