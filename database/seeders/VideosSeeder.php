<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Video;
use Illuminate\Database\Seeder;

final class VideosSeeder extends Seeder
{
    public function run(): void
    {
        // 動画は施設をまたいで使い回す前提（共通マスタ）
        $rows = [
            [
                'title' => 'PCの電源を入れる',
                'description' => '端末の起動手順',
                'duration_seconds' => 60,
                'url' => null,
                'is_active' => true,
            ],
            [
                'title' => 'Discordのサインアップ',
                'description' => 'アカウント作成と初回ログイン',
                'duration_seconds' => 180,
                'url' => null,
                'is_active' => true,
            ],
            [
                'title' => 'ログアウトとシャットダウン',
                'description' => '安全な終了手順',
                'duration_seconds' => 120,
                'url' => null,
                'is_active' => true,
            ],
        ];

        foreach ($rows as $row) {
            Video::query()->updateOrCreate(
                ['title' => $row['title']],
                $row,
            );
        }
    }
}

