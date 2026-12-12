<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('works', function (Blueprint $table) {
            $table->id(); // bigIncrements PRIMARY KEY NOT NULL
            $table->string('genre');
            $table->string('title');
            $table->text('about');
            $table->text('point');
            $table->string('type');
            $table->string('duration_start');
            $table->string('duration_end');
            $table->json('tools');
            $table->text('target');
            $table->text('purpose');
            $table->text('information_architecture');
            $table->text('design');
            $table->string('list_image_path');
            $table->string('detail_image_path');
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->string('url')->nullable();
            $table->json('tech_stack')->nullable();
            $table->string('github_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('works');
    }
};