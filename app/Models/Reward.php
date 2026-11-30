<?php

namespace App\Models;

use App\Enums\PointType;
use Database\Factories\RewardFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string|null $description
 * @property int $points_cost
 * @property int|null $redemptions_count
 */
class Reward extends Model
{
    /** @use HasFactory<RewardFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = [
        'title',
        'description',
        'points_cost',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'points_cost' => 'integer',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<PointTransaction, $this> */
    public function redemptions(): HasMany
    {
        return $this->hasMany(PointTransaction::class)->where('type', PointType::Redeem->value);
    }
}
