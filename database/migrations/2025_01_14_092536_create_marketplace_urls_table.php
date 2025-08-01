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
        Schema::create('marketplace_urls', function (Blueprint $table) {
            $table->id();
            $table->text('url')->nullable();
            $table->string('event_name', 500)->nullable();
            $table->dateTime('event_date')->nullable();
            $table->integer('site_id')->nullable();            
            $table->integer('category_id')->nullable();
            $table->longText('tickets')->nullable();            
            $table->string('event_place', 1000)->nullable();
            $table->string('event_title', 5000)->nullable();
            $table->string('event_id', 255)->nullable();
            $table->longText('sold_tickets')->nullable();
            $table->string('club_1', 500)->nullable();
            $table->string('club_2', 500)->nullable();
            $table->dateTime('scrap_event_date')->nullable();
            $table->integer('errno')->nullable();  
            $table->tinyInteger('has_fail')->default('0')->nullable();
            $table->integer('fail_count')->default('0')->nullable();  
            $table->string('failed_http_code')->nullable(); 
            $table->tinyInteger('has_run')->default('0')->nullable();  
            $table->dateTime('last_run_time')->nullable();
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
        Schema::dropIfExists('marketplace_urls');
    }
};
