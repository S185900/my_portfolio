<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_flows', function (Blueprint $table) {
            $table->id(); // bigIncrements PRIMARY KEY NOT NULL
            $table->foreignId('work_id')->constrained('works')->cascadeOnDelete();
            $table->string('image_path');
            $table->string('page_title');
            $table->text('description');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_flows');
    }
};