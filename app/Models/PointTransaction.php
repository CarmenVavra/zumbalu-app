<?php

namespace App\Models;

use App\Enums\PointType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $workout_session_id
 * @property int|null $reward_id
 * @property PointType $type
 * @property int $points
 * @property string $reason
 * @property Carbon $occurred_at
 */
class PointTransaction extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'workout_session_id',
        'reward_id',
        'type',
        'points',
        'reason',
        'occurred_at',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'type' => PointType::class,
            'points' => 'integer',
            'occurred_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<WorkoutSession, $this> */
    public function workoutSession(): BelongsTo
    {
        return $this->belongsTo(WorkoutSession::class);
    }

    /** @return BelongsTo<Reward, $this> */
    public function reward(): BelongsTo
    {
        return $this->belongsTo(Reward::class);
    }
}
