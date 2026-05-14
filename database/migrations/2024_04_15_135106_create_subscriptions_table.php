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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('plan_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('customer_id')->nullable();
            $table->string('subscription_id')->nullable();
            $table->string('amount_total')->nullable();
            $table->unsignedBigInteger('total_course_count')->default(0);
            $table->unsignedBigInteger('available_course_count')->default(0);
            $table->string('sub_id')->nullable();
            $table->string('status')->nullable();
            $table->string('current_period_start')->nullable();
            $table->string('current_period_end')->nullable();
            $table->unsignedTinyInteger('is_active')->default(1);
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
        Schema::dropIfExists('subscriptions');
    }
};
