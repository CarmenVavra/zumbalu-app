<?php

namespace App\Http\Controllers;

use App\Enums\Mood;
use App\Enums\SessionStatus;
use App\Http\Requests\MoodAfterRequest;
use App\Http\Requests\StartWorkoutRequest;
use App\Http\Resources\WorkoutSessionResource;
use App\Models\DvdVideo;
use App\Models\WorkoutSession;
use App\Services\ProgressService;
use App\Services\WorkoutTimerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkoutSessionController extends Controller
{
    public function __construct(private readonly WorkoutTimerService $timer) {}

    public function store(StartWorkoutRequest $request): RedirectResponse
    {
        $user = $request->user();
        $videoId = $request->validated('dvd_video_id');
        $video = $videoId ? $user->dvdVideos()->findOrFail($videoId) : null;
        $mood = Mood::tryFrom((string) $request->validated('mood_before'));
        $target = $request->validated('target_minutes');

        $this->timer->start($user, $video instanceof DvdVideo ? $video : null, $target === null ? null : (int) $target, $mood);

        return redirect()->route('timer');
    }

    public function pause(Request $request, WorkoutSession $workout): WorkoutSessionResource|RedirectResponse
    {
        $this->timer->pause($workout);

        return $this->timerResponse($request, $workout);
    }

    public function resume(Request $request, WorkoutSession $workout): WorkoutSessionResource|RedirectResponse
    {
        $this->timer->resume($workout);

        return $this->timerResponse($request, $workout);
    }

    public function finish(WorkoutSession $workout): RedirectResponse
    {
        $this->timer->finish($workout);

        return redirect()->route('sessions.show', $workout);
    }

    public function destroy(WorkoutSession $workout): RedirectResponse
    {
        if ($workout->status === SessionStatus::Finished) {
            return redirect()->route('progress');
        }

        $this->timer->discard($workout);

        return redirect()->route('today')->with('status', 'Session verworfen – kein Problem, starte einfach neu, wenn dir danach ist.');
    }

    public function show(Request $request, WorkoutSession $workout, ProgressService $progress): View|RedirectResponse
    {
        if ($workout->status !== SessionStatus::Finished) {
            return redirect()->route('timer');
        }

        $user = $request->user();
        $workout->load(['dvdVideo', 'pointTransactions']);

        $previous = $user->workoutSessions()
            ->finished()
            ->whereKeyNot($workout->id)
            ->where('ended_at', '<=', $workout->ended_at)
            ->orderByDesc('ended_at')
            ->first();

        $previousBestSeconds = (int) $user->workoutSessions()
            ->finished()
            ->whereKeyNot($workout->id)
            ->where('ended_at', '<=', $workout->ended_at)
            ->max('active_seconds');

        $minutes = $workout->activeMinutes();
        $previousMinutes = $previous?->activeMinutes();
        $previousBestMinutes = $previousBestSeconds > 0 ? WorkoutSession::secondsToMinutes($previousBestSeconds) : null;
        $isNewBest = $previousBestMinutes !== null && $minutes > $previousBestMinutes;
        $delta = $previousMinutes === null ? null : $minutes - $previousMinutes;

        $points = $progress->points($user);
        $goals = $progress->rewardGoals($user, $points['balance']);
        $transactions = $workout->pointTransactions;

        return view('sessions.show', compact(
            'workout',
            'minutes',
            'previousMinutes',
            'previousBestMinutes',
            'isNewBest',
            'delta',
            'points',
            'goals',
            'transactions',
        ));
    }

    public function mood(MoodAfterRequest $request, WorkoutSession $workout): WorkoutSessionResource|RedirectResponse
    {
        $workout->forceFill(['mood_after' => (int) $request->validated('mood_after')])->save();

        if ($request->expectsJson()) {
            return new WorkoutSessionResource($workout);
        }

        return redirect()->route('sessions.show', $workout)->with('status', 'Danke! Stimmung gespeichert.');
    }

    private function timerResponse(Request $request, WorkoutSession $workout): WorkoutSessionResource|RedirectResponse
    {
        return $request->expectsJson()
            ? new WorkoutSessionResource($workout)
            : redirect()->route('timer');
    }
}
