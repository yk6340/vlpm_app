<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_questions', function (Blueprint $table): void {
            $table->id();

            // 動画に紐づく（動画が消えたら設問も消す）
            $table->foreignId('video_id')
                ->constrained('videos')
                ->cascadeOnDelete();

            $table->text('prompt'); // 問題文
            $table->text('explanation')->nullable(); // 解説（任意）

            $table->unsignedInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['video_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_questions');
    }
};
