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
        Schema::create('tixstock_event_cat_sections', function (Blueprint $table) {
            $table->bigIncrements('id'); // Primary key (BIGINT, Auto-increment)
            $table->string('event_id', 255)->nullable(); // Indexable, nullable string
            $table->string('category_name', 255)->nullable(); // Indexable, nullable string
            $table->string('category_type', 255)->nullable(); // Nullable string
            $table->string('section_name', 255)->nullable(); // Indexable, nullable string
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
        Schema::dropIfExists('tixstock_event_cat_sections');
    }
};
