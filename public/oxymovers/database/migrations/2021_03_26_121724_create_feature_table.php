<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFeatureTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('feature', function (Blueprint $table) {
            $table->id();
            $table->string('heading_1',500)->nullable();
            $table->string('heading_2',500)->nullable();
            $table->string('heading_3',500)->nullable();
            $table->string('heading_4',500)->nullable();
            $table->string('heading_5',500)->nullable();
            $table->string('heading_6',500)->nullable();
            $table->string('description_1',500)->nullable();
            $table->string('description_2',500)->nullable();
            $table->string('description_3',500)->nullable();
            $table->string('description_4',500)->nullable();
            $table->string('description_5',500)->nullable();
            $table->string('description_6',500)->nullable();
            
            $table->softDeletesTz();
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
        Schema::dropIfExists('feature');
    }
}
