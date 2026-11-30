<?php

namespace App\Models;

use App\Enums\Mood;
use App\Enums\SessionStatus;
use Carbon\CarbonInterface;
use Database\Factories\WorkoutSessionFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $dvd_video_id
 * @property string|null $video_title
 * @property SessionStatus $status
 * @property Carbon $started_at
 * @property Carbon|null $resumed_at
 * @property Carbon|null $paused_at
 * @property Carbon|null $ended_at
 * @property int $active_seconds
 * @property int $paused_seconds
 * @property int|null $target_minutes
 * @property Mood|null $mood_before
 * @property int|null $mood_after
 * @property int $points_awarded
 * @property string|null $notes
 * @property-read DvdVideo|null $dvdVideo Null for free training sessions.
 */
class WorkoutSession extends Model
{
    /** @use HasFactory<WorkoutSessionFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = [
        'dvd_video_id',
        'video_title',
        'status',
        'started_at',
        'resumed_at',
        'paused_at',
        'ended_at',
        'active_seconds',
        'paused_seconds',
        'target_minutes',
        'mood_before',
        'mood_after',
        'points_awarded',
        'notes',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'status' => SessionStatus::class,
            'mood_before' => Mood::class,
            'started_at' => 'datetime',
            'resumed_at' => 'datetime',
            'paused_at' => 'datetime',
            'ended_at' => 'datetime',
            'active_seconds' => 'integer',
            'paused_seconds' => 'integer',
            'target_minutes' => 'integer',
            'mood_after' => 'integer',
            'points_awarded' => 'integer',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<DvdVideo, $this> */
    public function dvdVideo(): BelongsTo
    {
        return $this->belongsTo(DvdVideo::class)->withTrashed();
    }

    /** @return HasMany<PointTransaction, $this> */
    public function pointTransactions(): HasMany
    {
        return $this->hasMany(PointTransaction::class);
    }

    /** @param  Builder<WorkoutSession>  $query */
    public function scopeFinished(Builder $query): void
    {
        $query->where('status', SessionStatus::Finished->value);
    }

    /** @param  Builder<WorkoutSession>  $query */
    public function scopeOpen(Builder $query): void
    {
        $query->whereIn('status', [SessionStatus::Running->value, SessionStatus::Paused->value]);
    }

    /** Round active seconds to whole minutes (at least 1 once you danced at all). */
    public static function secondsToMinutes(int $seconds): int
    {
        if ($seconds <= 0) {
            return 0;
        }

        return max(1, (int) round($seconds / 60));
    }

    public function activeMinutes(): int
    {
        return self::secondsToMinutes($this->active_seconds);
    }

    /** Active seconds including the currently running stretch. */
    public function currentActiveSeconds(?CarbonInterface $now = null): int
    {
        $now ??= now();
        $seconds = $this->active_seconds;

        if ($this->status === SessionStatus::Running && $this->resumed_at) {
            $seconds += max(0, (int) $this->resumed_at->diffInSeconds($now));
        }

        return $seconds;
    }

    /** Paused seconds including the currently running pause. */
    public function currentPausedSeconds(?CarbonInterface $now = null): int
    {
        $now ??= now();
        $seconds = $this->paused_seconds;

        if ($this->status === SessionStatus::Paused && $this->paused_at) {
            $seconds += max(0, (int) $this->paused_at->diffInSeconds($now));
        }

        return $seconds;
    }

    public function displayTitle(): string
    {
        return $this->dvdVideo->title ?? $this->video_title ?? 'Freies Training';
    }
}
