<?php

namespace App\Http\Controllers;

use App\Enums\Mood;
use App\Http\Requests\TodayRequest;
use App\Services\ProgressService;
use App\Services\WorkoutSuggestionService;
use App\Services\WorkoutTimerService;
use Illuminate\View\View;

class TodayController extends Controller
{
    public function __invoke(
        TodayRequest $request,
        WorkoutSuggestionService $suggestions,
        ProgressService $progress,
        WorkoutTimerService $timer,
    ): View {
        $user = $request->user();
        $mood = $request->mood();

        $suggestion = $suggestions->suggest($user, $mood, $request->offset());
        $isReturning = $suggestions->userIsReturning($user);
        $openSession = $timer->openSession($user);
        $moods = Mood::cases();

        $days = $progress->lastSevenDays($user);
        $weekMinutes = array_sum(array_column($days, 'minutes'));
        $lastSession = $progress->lastSession($user);
        $bestSession = $progress->bestSession($user);
        $points = $progress->points($user);
        $goals = $progress->rewardGoals($user, $points['balance']);
        $quickStartMinutes = WorkoutSuggestionService::QUICK_START_MINUTES;

        return view('today.index', compact(
            'user',
            'mood',
            'moods',
            'suggestion',
            'isReturning',
            'openSession',
            'days',
            'weekMinutes',
            'lastSession',
            'bestSession',
            'points',
            'goals',
            'quickStartMinutes',
        ));
    }
}
