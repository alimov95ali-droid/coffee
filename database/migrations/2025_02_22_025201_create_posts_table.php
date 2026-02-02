<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string("title_uz");
            $table->string("title_ru");
            $table->string("image")->nullable();
            $table->string("slug")->unique();
            $table->string("category_id");
            $table->integer("view")->default(0);
            $table->text('body_uz');
            $table->text('body_ru');
            $table->string("meta_title");
            $table->string('meta_description');
            $table->string('meta_keywords');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
