<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

final class Facility extends Model
{
    use HasFactory;

    /**
     * 一括代入を許可する属性
     *
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'name',
        'is_active',
    ];

    /**
     * 属性の型変換
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * 施設設定（1対1）
     */
    public function settings(): HasOne
    {
        return $this->hasOne(FacilitySetting::class, 'facility_id');
    }

    /**
     * 所属ユーザー（1対多）
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'facility_id');
    }
}
