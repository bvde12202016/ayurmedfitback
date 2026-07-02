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
            $table->string('title',500)->nullable();
            $table->string('logo',500)->nullable();
            $table->string('email',500)->nullable();
            $table->string('phone_no',500)->nullable();
            $table->text('address')->nullable();
            $table->text('fb-link')->nullable();
            $table->text('twitter-link')->nullable();
            $table->text('linked-in-link')->nullable();
            $table->text('instagram-link')->nullable();
            $table->text('contact-person-1')->nullable();
            $table->text('contact-person-2')->nullable();
            $table->text('contact-person-3')->nullable();
            $table->text('about-heading')->nullable();
            $table->text('description')->nullable();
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
        Schema::dropIfExists('settings');
    }
}
