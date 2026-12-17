<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('talks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('track_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->dateTime('starts_at');
            $table->unsignedSmallInteger('duration_minutes')->default(40);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['event_id', 'starts_at']);
            $table->index('track_id');
        });

        // Доклад может читать несколько спикеров
        Schema::create('speaker_talk', function (Blueprint $table) {
            $table->foreignId('talk_id')->constrained()->cascadeOnDelete();
            $table->foreignId('speaker_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('sort')->default(0);

            $table->primary(['talk_id', 'speaker_id']);
            $table->index('speaker_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('speaker_talk');
        Schema::dropIfExists('talks');
    }
};
