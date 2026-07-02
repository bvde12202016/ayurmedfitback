<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->longText('dynamic_line')->nullable();
            $table->longText('description')->nullable();
            $table->text('short_des')->nullable();
            $table->string('logo')->nullable();
            $table->string('photo')->nullable(); 
			$table->string('photo_1')->nullable();
			$table->string('photo_2')->nullable();
			$table->string('photo_3')->nullable();
			$table->string('photo_4')->nullable();
			$table->string('banner_2')->nullable();
			$table->string('banner_1')->nullable();
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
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
        Schema::dropIfExists('settings');
    }
}
