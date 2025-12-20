<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;

final class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',

        // 施設スコープ認証・運用向け
        'facility_id',
        'role',
        'login_id',
        'learner_code',
        'is_active',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',

            // 施設スコープ向け
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    /**
     * Get the user's initials.
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn(string $word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    /**
     * 所属施設
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    /**
     * ロール判定（UI/ポリシー/ミドルウェアで使う）
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isLearner(): bool
    {
        return $this->role === 'learner';
    }

    /**
     * アクティブ判定（停止ユーザーを弾く用途）
     */
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }
    /**
     * 画面表示用の利用者名を返す
     * 匿名化ONなら安定した匿名名を返す（リロードしても同じ）
     */
    public function displayLearnerName(bool $anonymizeMode): string
    {
        if ($anonymizeMode === false) {
            return $this->name;
        }

        // 施設ID + ユーザーIDから安定した短いIDを作る（英数字）
        $base = (string) ($this->facility_id ?? 0) . '-' . (string) $this->id;

        return 'C' . Str::upper(substr(sha1($base), 0, 6));
    }
}
