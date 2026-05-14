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
        Schema::table('banners', function (Blueprint $table) {
            $table->text('sub_heading_one')->after('sub_title')->nullable();
            $table->text('sub_heading_two')->after('sub_heading_one')->nullable();
            $table->text('sub_heading_three')->after('sub_heading_two')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->dropColumn('sub_heading_one');
            $table->dropColumn('sub_heading_two');
            $table->dropColumn('sub_heading_three');
        });
    }
};
