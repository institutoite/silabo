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
        Schema::create('syllables', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('text');
            $table->string('image_url')->nullable();
            $table->string('audio_url')->nullable();
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('words', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('text');
            $table->string('image_url')->nullable();
            $table->string('audio_url')->nullable();
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('sentences', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->text('text');
            $table->string('image_url')->nullable();
            $table->string('audio_url')->nullable();
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('word_syllable', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('word_id')->constrained()->cascadeOnDelete();
            $table->foreignId('syllable_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();

            $table->unique(['word_id', 'syllable_id', 'position']);
        });

        Schema::create('sentence_word', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('sentence_id')->constrained()->cascadeOnDelete();
            $table->foreignId('word_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();

            $table->unique(['sentence_id', 'word_id', 'position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sentence_word');
        Schema::dropIfExists('word_syllable');
        Schema::dropIfExists('sentences');
        Schema::dropIfExists('words');
        Schema::dropIfExists('syllables');
    }
};
