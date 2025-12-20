<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class TestAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'video_id',
        'question_id',
        'selected_choice_id',
        'passed',
        'attempted_at',
        'passed_at',
    ];

    protected function casts(): array
    {
        return [
            'passed' => 'boolean',
            'attempted_at' => 'datetime',
            'passed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function video(): BelongsTo
    {
        return $this->belongsTo(Video::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(TestQuestion::class, 'question_id');
    }

    public function selectedChoice(): BelongsTo
    {
        return $this->belongsTo(TestChoice::class, 'selected_choice_id');
    }
}
