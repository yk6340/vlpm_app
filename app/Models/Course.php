<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class Course extends Model
{
    use HasFactory;

    /**
     * 一括代入を許可する属性
     *
     * @var list<string>
     */
    protected $fillable = [
        'facility_id',
        'title',
        'description',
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
     * 施設（多対1）
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class, 'facility_id');
    }

    /**
     * 動画（多対多）
     */
    public function videos(): BelongsToMany
    {
        return $this->belongsToMany(Video::class, 'course_videos')
            ->withPivot(['sort_order', 'is_required'])
            ->withTimestamps();
    }
}
