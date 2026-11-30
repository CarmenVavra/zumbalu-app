<?php

namespace App\Models;

use App\Enums\Difficulty;
use App\Enums\SessionStatus;
use Database\Factories\DvdVideoFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $dvd_label
 * @property string|null $description
 * @property Difficulty $difficulty
 * @property int|null $estimated_minutes
 * @property string|null $notes
 * @property int $sort_order
 * @property bool $is_active
 * @property int|null $finished_sessions_count
 * @property string|null $last_danced_at
 * @property int|null $last_active_seconds
 */
class DvdVideo extends Model
{
    /** @use HasFactory<DvdVideoFactory> */
    use HasFactory, SoftDeletes;

    /** @var list<string> */
    protected $fillable = [
        'title',
        'dvd_label',
        'description',
        'difficulty',
        'estimated_minutes',
        'notes',
        'sort_order',
        'is_active',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'difficulty' => Difficulty::class,
            'estimated_minutes' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<WorkoutSession, $this> */
    public function workoutSessions(): HasMany
    {
        return $this->hasMany(WorkoutSession::class);
    }

    /**
     * Adds finished session count, last danced date and last active seconds
     * as sub-selects (no N+1 when listing the catalog).
     *
     * @param  Builder<DvdVideo>  $query
     */
    public function scopeWithStats(Builder $query): void
    {
        $finished = fn ($q) => $q->where('status', SessionStatus::Finished->value);

        $query->select('dvd_videos.*')
            ->withCount(['workoutSessions as finished_sessions_count' => $finished])
            ->withMax(['workoutSessions as last_danced_at' => $finished], 'ended_at')
            ->addSelect(['last_active_seconds' => WorkoutSession::query()
                ->select('active_seconds')
                ->whereColumn('dvd_video_id', 'dvd_videos.id')
                ->where('status', SessionStatus::Finished->value)
                ->orderByDesc('ended_at')
                ->limit(1),
            ]);
    }

    /**
     * Free-text search over title, DVD label, description and notes.
     * Uses parameter binding; LIKE wildcards in the term are escaped.
     *
     * @param  Builder<DvdVideo>  $query
     */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        $term = trim((string) $term);
        if ($term === '') {
            return;
        }

        $like = '%'.addcslashes($term, '%_\\').'%';
        $query->where(function (Builder $q) use ($like) {
            $q->where('title', 'like', $like)
                ->orWhere('dvd_label', 'like', $like)
                ->orWhere('description', 'like', $like)
                ->orWhere('notes', 'like', $like);
        });
    }

    public function lastMinutes(): ?int
    {
        return $this->last_active_seconds === null
            ? null
            : WorkoutSession::secondsToMinutes((int) $this->last_active_seconds);
    }
}
