<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Video;
use Illuminate\Database\Seeder;

final class CourseVideosSeeder extends Seeder
{
    public function run(): void
    {
        $videos = Video::query()
            ->where('is_active', 1)
            ->orderBy('id')
            ->get()
            ->keyBy('title');

        $course = Course::query()
            ->where('title', '基本操作コース')
            ->get();

        foreach ($course as $c) {
            // このsyncは「基本操作コースに紐付く動画」をこの3本に揃える（MVP向けでOK）
            $c->videos()->sync([
                $videos['PCの電源を入れる']->id => [
                    'sort_order' => 10,
                    'is_required' => true,
                ],
                $videos['Discordのサインアップ']->id => [
                    'sort_order' => 20,
                    'is_required' => true,
                ],
                $videos['ログアウトとシャットダウン']->id => [
                    'sort_order' => 30,
                    'is_required' => true,
                ],
            ]);
        }
    }
}
