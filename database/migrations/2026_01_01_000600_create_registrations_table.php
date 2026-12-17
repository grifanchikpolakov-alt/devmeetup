<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('track_id')->nullable()->constrained()->nullOnDelete(); // интересующий трек
            $table->string('company')->nullable();
            // registered | cancelled
            $table->string('status', 20)->default('registered');
            $table->string('ticket_code', 20)->unique();
            $table->dateTime('attended_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->timestamps();

            // Одна запись на пару «мероприятие — участник»; отмена меняет статус
            $table->unique(['event_id', 'user_id']);
            $table->index(['event_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
