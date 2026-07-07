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
            $table->string('title')->nullable();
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
            $table->string('twitter')->nullable();
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('linked_in')->nullable();
            $table->longText('marquee')->nullable();
            $table->string('bottom_logo')->nullable();
            $table->string('banner_title')->nullable();
            $table->string('banner_highlight')->nullable();
            $table->string('banner_link')->nullable();
            $table->string('brand_image')->nullable();
            $table->string('health_image')->nullable();
            $table->string('google_client_id')->nullable();
            $table->string('google_client_secret')->nullable();
            $table->string('google_redirect')->nullable();
            $table->string('razorpay_secret_key')->nullable();
            $table->string('razorpay_client_key')->nullable();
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
