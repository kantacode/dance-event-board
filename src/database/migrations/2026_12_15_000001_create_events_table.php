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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('genre_id')->constrained()->restrictOnDelete();
            $table->string('title', 100);
            $table->text('description');
            $table->dateTime('held_at');
            $table->string('venue', 100);
            $table->string('prefecture', 10)->index();
            $table->date('entry_deadline')->index();
            $table->unsignedInteger('entry_fee')->default(0);
            $table->string('contact');
            $table->boolean('is_beginner_ok')->default(false);
            $table->string('flyer_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
