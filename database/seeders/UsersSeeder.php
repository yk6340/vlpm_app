<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Database\Seeder;

final class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $facilities = Facility::query()->orderBy('id')->get();

        foreach ($facilities as $facility) {
            // admin（施設ごとに login_id は同じでもOK：複合ユニークが facility_id + login_id だから）
            User::query()->create([
                'name' => "{$facility->name} 管理者",
                'email' => "admin+{$facility->code}@example.test",
                'password' => 'password', // castsの'hash'で自動ハッシュされる
                'facility_id' => $facility->id,
                'role' => 'admin',
                'login_id' => 'admin',
                'learner_code' => null,
                'is_active' => true,
                'last_login_at' => null,
            ]);

            // staff
            User::query()->create([
                'name' => "{$facility->name} スタッフ",
                'email' => "staff+{$facility->code}@example.test",
                'password' => 'password',
                'facility_id' => $facility->id,
                'role' => 'staff',
                'login_id' => 'staff',
                'learner_code' => null,
                'is_active' => true,
                'last_login_at' => null,
            ]);

            // learner（3人）
            for ($i = 1; $i <= 3; $i++) {
                User::query()->create([
                    'name' => "{$facility->name} 利用者{$i}",
                    'email' => "learner{$i}+{$facility->code}@example.test",
                    'password' => 'password',
                    'facility_id' => $facility->id,
                    'role' => 'learner',
                    'login_id' => "u{$i}",
                    'learner_code' => "L-{$facility->code}-" . str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                    'is_active' => true,
                    'last_login_at' => null,
                ]);
            }
        }
    }
}

