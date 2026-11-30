<?php

namespace App\Http\Controllers;

use App\Http\Requests\TimerSetupRequest;
use App\Http\Resources\WorkoutSessionResource;
use App\Services\ProgressService;
use App\Services\WorkoutSuggestionService;
use App\Services\WorkoutTimerService;
use Illuminate\View\View;

class TimerController extends Controller
{
    public function show(
        TimerSetupRequest $request,
        WorkoutTimerService $timer,
        WorkoutSuggestionService $suggestions,
        ProgressService $progress,
    ): View {
        $user = $request->user();
        $lastSession = $progress->lastSession($user);
        $bestSession = $progress->bestSession($user);

        $session = $timer->openSession($user);
        if ($session) {
            $state = (new WorkoutSessionResource($session))->resolve($request);

            return view('timer.running', compact('session', 'state', 'lastSession', 'bestSession'));
        }

        $mood = $request->rememberedMood();
        $duration = $suggestions->suggestDuration($user, $mood);
        $videos = $user->dvdVideos()->where('is_active', true)->withStats()->orderBy('title')->get();
        $selectedId = $request->videoId();
        if ($selectedId !== null && ! $videos->contains('id', $selectedId)) {
            $selectedId = null;
        }

        return view('timer.setup', compact('videos', 'selectedId', 'duration', 'mood', 'lastSession', 'bestSession'));
    }
}
