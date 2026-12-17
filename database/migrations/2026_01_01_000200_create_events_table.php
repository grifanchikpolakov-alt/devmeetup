<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('number')->unique();       // 42
            $table->string('title');                            // ДевМитап #42
            $table->string('subtitle')->nullable();             // Весна
            $table->string('slug')->unique();
            $table->string('excerpt', 500)->nullable();         // лид на главной
            $table->text('description')->nullable();           // markdown
            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();
            $table->string('city', 80);
            $table->string('venue')->nullable();                // лофт «Код»
            $table->string('address')->nullable();
            $table->unsignedInteger('capacity');
            $table->string('poster')->nullable();
            $table->boolean('registration_open')->default(true);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_published', 'starts_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
