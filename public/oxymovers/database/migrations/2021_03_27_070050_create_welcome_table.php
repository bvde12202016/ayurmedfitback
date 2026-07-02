<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWelcomeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('welcome', function (Blueprint $table) {
            $table->id();
            $table->string('title',500)->nullable();
            $table->string('summary',500)->nullable();
            $table->string('description',500)->nullable();
            $table->string('image',500)->nullable();
            $table->string('title_1',500)->nullable();
            $table->string('description_1',500)->nullable();
            $table->string('title_2',500)->nullable();
            $table->string('description_2',500)->nullable();
            $table->string('title_3',500)->nullable();
            $table->string('description_3',500)->nullable();
            $table->string('title_4',500)->nullable();
            $table->string('description_4',500)->nullable();
            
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
        Schema::dropIfExists('welcome');
    }
}
