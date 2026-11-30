<?php

namespace App\Http\Resources;

use App\Models\WorkoutSession;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Timer state for the Alpine timer component. All times are derived from
 * server timestamps, so the client can recompute after reloads/screen lock.
 *
 * @mixin WorkoutSession
 */
class WorkoutSessionResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $now = now();

        return [
            'id' => $this->id,
            'status' => $this->status->value,
            'title' => $this->resource->displayTitle(),
            'target_minutes' => $this->target_minutes,
            'active_seconds' => $this->resource->currentActiveSeconds($now),
            'paused_seconds' => $this->resource->currentPausedSeconds($now),
            'current_pause_seconds' => $this->paused_at ? max(0, (int) $this->paused_at->diffInSeconds($now)) : 0,
            'mood_after' => $this->mood_after,
            'points_awarded' => $this->points_awarded,
            'server_now' => $now->getTimestampMs(),
            'started_at' => $this->started_at->toIso8601String(),
            'ended_at' => $this->ended_at?->toIso8601String(),
        ];
    }
}
