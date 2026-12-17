<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('talk_id')->constrained()->cascadeOnDelete();
            $table->string('title')->nullable();                // по умолчанию — название доклада
            $table->string('url')->nullable();                  // YouTube / VK Видео / Rutube
            $table->string('file')->nullable();                 // загруженный mp4
            $table->string('thumbnail')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->boolean('is_published')->default(true);
            $table->dateTime('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_published', 'published_at']);
            $table->index('talk_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
