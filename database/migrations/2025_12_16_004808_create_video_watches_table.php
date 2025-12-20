<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_watches', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('video_id')->constrained('videos')->cascadeOnDelete();

            $table->dateTime('last_watched_at')->nullable();
            $table->unsignedInteger('watched_seconds')->default(0);
            $table->boolean('is_completed')->default(false);
            $table->dateTime('completed_at')->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'video_id']);
            $table->index(['user_id', 'is_completed']);
            $table->index(['video_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_watches');
    }
};
