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
        Schema::table('courses', function (Blueprint $table) {
          $table->foreignId('subscription_id')->nullable()->after('subcategory_id')->constrained('subscriptions')->onDelete('set null');
           $table->unsignedTinyInteger('is_complete')->after('is_approved')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['subscription_id']);
            $table->dropColumn('is_complete');
        });
    }
};
