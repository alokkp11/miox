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
        Schema::table('tixstock_event_cat_sections', function (Blueprint $table) {
            $table->string('category_id', 255)->nullable()->after('event_id');
            $table->string('section_id', 255)->nullable()->after('category_name');
            $table->dropColumn(['category_type']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tixstock_event_cat_sections', function (Blueprint $table) {
            $table->dropColumn(['category_id','section_id']);
        });
    }
};
