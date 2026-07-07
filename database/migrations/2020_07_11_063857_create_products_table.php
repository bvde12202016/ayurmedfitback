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
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();
            $table->longText('specification')->nullable();
            $table->text('photo')->nullable();
            $table->boolean('new_arrival')->nullable();
            $table->BigInteger('sort_order')->default(0);
			$table->integer('stock')->default(1);
            
			$table->enum('status',['active','inactive'])->default('inactive');
            $table->float('price')->nullable();
            $table->float('sale_price')->nullable();
            $table->string('tax')->nullable();
            $table->string('hsn_code')->nullable();
            $table->float('discount')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_trending')->default(false);
			$table->text('trending_photo')->nullable();
            $table->boolean('is_playground')->default(false);
			$table->text('playground_photo')->nullable();
            $table->unsignedBigInteger('cat_id')->nullable();
            $table->unsignedBigInteger('child_cat_id')->nullable();
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->string('size')->nullable();
            $table->float('weight')->nullable();
            $table->string('condition')->nullable();
            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('SET NULL');
            $table->foreign('cat_id')->references('id')->on('categories')->onDelete('SET NULL');
            $table->foreign('child_cat_id')->references('id')->on('categories')->onDelete('SET NULL');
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
