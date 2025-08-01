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
        Schema::create('tixstock_event_categories', function (Blueprint $table) {
            $table->bigIncrements('id'); // BIGINT primary key with auto-increment
            $table->string('name', 255)->nullable(); // Nullable VARCHAR column
            $table->string('parent_1', 255)->nullable(); // Nullable VARCHAR column
            $table->string('parent_2', 255)->nullable(); // Nullable VARCHAR column
            $table->string('parent_3', 255)->nullable(); // Nullable VARCHAR column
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
        Schema::dropIfExists('tixstock_event_categories');
    }
};
