<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_attempts', function (Blueprint $table): void {
            $table->id();

            // 誰が
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // どの動画の
            $table->foreignId('video_id')
                ->constrained('videos')
                ->cascadeOnDelete();

            // どの設問を解いたか（MVP: 1動画1問想定だが、明示で持つ）
            $table->foreignId('question_id')
                ->constrained('test_questions')
                ->cascadeOnDelete();

            // 選んだ選択肢（選択肢が後で消えても履歴は残したいのでNULL許可 + SET NULL）
            $table->foreignId('selected_choice_id')
                ->nullable()
                ->constrained('test_choices')
                ->nullOnDelete();

            // 合否（MVPはこれで進捗に使う）
            $table->boolean('passed')->default(false);

            // いつ受けたか/いつ合格したか
            $table->dateTime('attempted_at')->nullable();
            $table->dateTime('passed_at')->nullable();

            $table->timestamps();

            // 1ユーザー×1動画は1レコード（常に最新状態に更新）
            $table->unique(['user_id', 'video_id']);

            // よく使う検索（スタッフ一覧で効く）
            $table->index(['video_id', 'passed']);
            $table->index(['user_id', 'passed']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_attempts');
    }
};
