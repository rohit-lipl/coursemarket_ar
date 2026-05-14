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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('subcategory_id')->nullable();
            $table->string('title')->nullable();
            $table->string('slug')->nullable();
            $table->longText('description')->nullable();
            $table->longText('length')->nullable();
            $table->double('online_price',2)->nullable();
            $table->double('download_price',2)->nullable();
            $table->double('old_price',2)->nullable();
            $table->longText('poster_image_url')->nullable();
            $table->longText('preview_video_url')->nullable();
            $table->unsignedTinyInteger('is_download')->default(0);
            $table->unsignedTinyInteger('is_active')->default(1);
            $table->unsignedTinyInteger('is_approved')->default(0);
            $table->foreign('subcategory_id')->references('id')->on('categories')->onDelete('cascade');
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
        Schema::dropIfExists('courses');
    }
};
