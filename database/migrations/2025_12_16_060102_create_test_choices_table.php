<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_choices', function (Blueprint $table): void {
            $table->id();

            // 設問に紐づく（設問が消えたら選択肢も消す）
            $table->foreignId('question_id')
                ->constrained('test_questions')
                ->cascadeOnDelete();

            $table->string('label', 255); // 選択肢文
            $table->boolean('is_correct')->default(false);
            $table->unsignedInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['question_id', 'is_active']);
            $table->index(['question_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_choices');
    }
};
