<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tixstock_event_venues', function (Blueprint $table) {
            $table->bigIncrements('id'); // 'id' column
            $table->string('name', 255); // 'name' column
            $table->string('address_line_1', 255)->nullable(); // 'address_line_1'
            $table->string('address_line_2', 255)->nullable(); // 'address_line_2'
            $table->string('city', 255)->nullable(); // 'city'
            $table->string('state', 255)->nullable(); // 'state'
            $table->string('postcode', 255)->nullable(); // 'postcode'
            $table->string('country_code', 255)->nullable(); // 'country_code'
            $table->decimal('latitude', 10, 6)->nullable(); // 'latitude'
            $table->decimal('longitude', 10, 6)->nullable(); // 'longitude'
            $table->timestamps(); // 'created_at' and 'updated_at'
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tixstock_event_venues');
    }
};
