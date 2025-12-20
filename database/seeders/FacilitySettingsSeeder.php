<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\FacilitySetting;
use App\Models\User;
use Illuminate\Database\Seeder;

final class FacilitySettingsSeeder extends Seeder
{
    public function run(): void
    {
        $facilities = Facility::query()->orderBy('id')->get();

        foreach ($facilities as $facility) {
            $adminId = User::query()
                ->where('facility_id', $facility->id)
                ->where('role', 'admin')
                ->value('id');

            FacilitySetting::query()->create([
                'facility_id' => $facility->id,
                'summary_template' => "【本日の学習まとめ】\n{date}\n{learner_name}: {summary}\n",
                'anonymize_mode' => false,
                'updated_by' => $adminId,
            ]);
        }
    }
}

