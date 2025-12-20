<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

final class FacilitiesSeeder extends Seeder
{
    public function run(): void
    {
        Facility::query()->create([
            'code' => 'F001',
            'name' => 'サンプル施設A',
            'is_active' => true,
        ]);

        Facility::query()->create([
            'code' => 'F002',
            'name' => 'サンプル施設B',
            'is_active' => true,
        ]);
    }
}

