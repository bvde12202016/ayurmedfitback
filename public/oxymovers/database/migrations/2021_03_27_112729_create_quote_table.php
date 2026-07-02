<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuoteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quote', function (Blueprint $table) {
            $table->id();
            $table->string('from',500)->nullable();
            $table->string('to',500)->nullable();
            $table->string('name',500)->nullable();
            $table->string('mobile',500)->nullable();
            $table->string('email',500)->nullable();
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
        Schema::dropIfExists('quote');
    }
}
