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
        Schema::create('tixstock_events', function (Blueprint $table) {
            $table->bigIncrements('id'); // BIGINT with auto-increment
            $table->string('name', 255)->nullable(); // Indexable string
            $table->string('event_id', 255)->nullable(); // Indexable string
            $table->string('datetime', 255)->nullable(); // String type for datetime
            $table->dateTime('formatted_event_date')->nullable(); // DATETIME
            $table->integer('venue_id')->nullable(); // INT for venue_id
            $table->integer('club_1_id')->nullable(); // INT for club_1_id
            $table->integer('club_2_id')->nullable(); // INT for club_2_id
            $table->integer('category_id')->nullable(); // INT for category_id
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
        Schema::dropIfExists('tixstock_events');
    }
};
