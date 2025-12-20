<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

final class Video extends Model
{
    use HasFactory;

    /**
     * 一括代入を許可する属性
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'description',
        'duration_seconds',
        'url',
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
            'duration_seconds' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * コース（多対多）
     */
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_videos')
            ->withPivot(['sort_order', 'is_required'])
            ->withTimestamps();
    }

    /**
     * 視聴記録（1対多）
     */
    public function watches(): HasMany
    {
        return $this->hasMany(VideoWatch::class, 'video_id');
    }
    public function testQuestions(): HasMany
    {
        return $this->hasMany(TestQuestion::class, 'video_id');
    }

    public function activeTestQuestion(): HasOne
    {
        return $this->hasOne(TestQuestion::class, 'video_id')
            ->where('is_active', true)
            ->orderBy('sort_order');
    }
}
