<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSizeVariantTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('size_variant', function (Blueprint $table) {
            $table->id();
            $table->Integer('product_id')->nullable();
            $table->string('weight')->nullable();
            $table->string('size')->nullable();
            $table->Float('price')->nullable();
            $table->Float('sale_price')->nullable();
            $table->string('image')->nullable();
            $table->BigInteger('stock')->nullable();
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
        Schema::dropIfExists('size_variant');
    }
}
