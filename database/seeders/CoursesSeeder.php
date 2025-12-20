<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Facility;
use Illuminate\Database\Seeder;

final class CoursesSeeder extends Seeder
{
    public function run(): void
    {
        // 施設ごとにコースを1つ作る（MVP）
        $facilities = Facility::query()
            ->where('is_active', 1)
            ->orderBy('id')
            ->get();

        foreach ($facilities as $facility) {
            Course::query()->updateOrCreate(
                [
                    'facility_id' => $facility->id,
                    'title' => '基本操作コース',
                ],
                [
                    'description' => '初期導入の基本手順',
                    'is_active' => true,
                ],
            );
        }
    }
}

