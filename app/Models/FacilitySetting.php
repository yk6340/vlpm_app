<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class FacilitySetting extends Model

{
    use HasFactory;

    /**
     * 対象テーブル名
     *
     * @var string
     */
    protected $table = 'facility_settings';

    /**
     * 主キー（facility_idがPK）
     *
     * @var string
     */
    protected $primaryKey = 'facility_id';

    /**
     * 主キーはAUTO_INCREMENTではない
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * 一括代入を許可する属性
     *
     * @var list<string>
     */
    protected $fillable = [
        'facility_id',
        'summary_template',
        'anonymize_mode',
        'updated_by',
    ];

    /**
     * 属性の型変換
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'anonymize_mode' => 'boolean',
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
     * 最終更新者（多対1）
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    /**
     * 主キーの型（facility_idはbigintなのでint扱い）
     *
     * @var string
     */
    protected $keyType = 'int';
}
