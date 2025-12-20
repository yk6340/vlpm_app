<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\TestChoice;
use App\Models\TestQuestion;
use App\Models\Video;
use Illuminate\Database\Seeder;

final class TestSeeder extends Seeder
{
    public function run(): void
    {
        $videos = Video::query()->orderBy('id')->get();

        foreach ($videos as $video) {
            $exists = TestQuestion::query()
                ->where('video_id', $video->id)
                ->exists();

            if ($exists) {
                continue;
            }

            $q = TestQuestion::query()->create([
                'video_id' => $video->id,
                'prompt' => "【理解チェック】「{$video->title}」について正しいのはどれ？",
                'explanation' => null,
                'sort_order' => 1,
                'is_active' => true,
            ]);

            // MVP用：選択肢3つ（先頭を正解にしておく）
            $choices = [
                ['label' => '動画の内容に沿った正しい説明（正解）', 'is_correct' => true,  'sort_order' => 1],
                ['label' => 'よくある勘違いの説明（不正解）',       'is_correct' => false, 'sort_order' => 2],
                ['label' => '関係ない説明（不正解）',               'is_correct' => false, 'sort_order' => 3],
            ];

            foreach ($choices as $c) {
                TestChoice::query()->create([
                    'question_id' => $q->id,
                    'label' => $c['label'],
                    'is_correct' => $c['is_correct'],
                    'sort_order' => $c['sort_order'],
                    'is_active' => true,
                ]);
            }
        }
    }
}

