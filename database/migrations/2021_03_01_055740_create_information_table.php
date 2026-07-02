<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInformationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('information', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
             $table->string('slug')->unique();
            $table->string('photo')->nullable();
            $table->longText('description')->nullable();
            $table->enum('status',['active','inactive'])->default('inactive');
            $table->boolean('head')->nullable();
            $table->boolean('shop')->nullable();
            $table->boolean('help')->nullable();
            $table->boolean('company')->nullable();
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
        Schema::dropIfExists('information');
    }
}
