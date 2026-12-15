<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('works', function (Blueprint $table) {
            $table->id();
            $table->string('genre'); // banners, illustrations, web-apps, others
            $table->string('title');
            $table->string('status')->default('draft'); // draft, published

            $table->string('type')->nullable();
            $table->string('duration_start', 20)->nullable();
            $table->string('duration_end', 20)->nullable();

            $table->text('about')->nullable();
            $table->text('point')->nullable();
            $table->text('target')->nullable();
            $table->text('purpose')->nullable();
            $table->text('information_architecture')->nullable();
            $table->text('design')->nullable();

            $table->json('tools')->nullable();

            $table->string('list_image_path')->nullable();
            $table->string('detail_image_path')->nullable();

            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);

            // Web Apps 専用項目
            $table->string('url')->nullable();
            $table->string('github_url')->nullable();
            $table->json('tech_stack')->nullable();

            $table->timestamps();

            $table->index(['genre', 'status', 'sort_order']);
            $table->index(['is_featured', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('works');
    }
};