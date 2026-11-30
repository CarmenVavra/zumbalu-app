<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProgressRequest;
use App\Models\Reward;
use App\Services\ProgressService;
use Illuminate\View\View;

class ProgressController extends Controller
{
    public function __construct(private readonly ProgressService $progress) {}

    public function index(ProgressRequest $request): View
    {
        return $this->page($request);
    }

    /**
     * Renders the progress page, optionally with the reward drawer opened.
     */
    public function page(ProgressRequest $request, ?Reward $editingReward = null): View
    {
        $user = $request->user();
        $tab = $editingReward ? 'belohnungen' : $request->tab();
        $now = now();

        $thisWeek = $this->progress->weekStats($user, $now->copy()->startOfWeek());
        $lastWeek = $this->progress->weekStats($user, $now->copy()->subWeek()->startOfWeek());
        $bestSession = $this->progress->bestSession($user);
        $overall = $this->progress->overall($user);
        $chartSessions = $this->progress->chartSessions($user);
        $history = $this->progress->history($user);
        $points = $this->progress->points($user);

        $rewards = $user->rewards()->withCount('redemptions')->orderBy('points_cost')->get();
        $transactions = $user->pointTransactions()
            ->with(['workoutSession.dvdVideo', 'reward'])
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->limit(20)
            ->get();
        $redeemId = $request->redeemId();

        return view('progress.index', compact(
            'tab',
            'thisWeek',
            'lastWeek',
            'bestSession',
            'overall',
            'chartSessions',
            'history',
            'points',
            'rewards',
            'transactions',
            'editingReward',
            'redeemId',
        ));
    }
}
