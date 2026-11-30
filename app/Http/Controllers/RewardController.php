<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientPointsException;
use App\Http\Requests\ProgressRequest;
use App\Http\Requests\RewardRequest;
use App\Models\Reward;
use App\Services\RewardRedemptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RewardController extends Controller
{
    public function create(ProgressRequest $request, ProgressController $progress): View
    {
        return $progress->page($request, new Reward(['points_cost' => 200]));
    }

    public function store(RewardRequest $request): RedirectResponse
    {
        $reward = $request->user()->rewards()->create($request->validated());

        return redirect()->route('progress', ['tab' => 'belohnungen'])
            ->with('status', '„'.$reward->title.'“ wartet jetzt in deiner Belohnungs-Bank.');
    }

    public function edit(ProgressRequest $request, ProgressController $progress, Reward $reward): View
    {
        return $progress->page($request, $reward);
    }

    public function update(RewardRequest $request, Reward $reward): RedirectResponse
    {
        $reward->update($request->validated());

        return redirect()->route('progress', ['tab' => 'belohnungen'])
            ->with('status', 'Belohnung gespeichert.');
    }

    public function destroy(Reward $reward): RedirectResponse
    {
        $title = $reward->title;
        $reward->delete();

        return redirect()->route('progress', ['tab' => 'belohnungen'])
            ->with('status', '„'.$title.'“ wurde gelöscht. Dein Punkteverlauf bleibt erhalten.');
    }

    public function redeem(Request $request, Reward $reward, RewardRedemptionService $redemptions): RedirectResponse
    {
        try {
            $redemptions->redeem($request->user(), $reward);
        } catch (InsufficientPointsException $e) {
            return redirect()->route('progress', ['tab' => 'belohnungen'])
                ->with('error', 'Fast geschafft! Dir fehlen noch '.$e->missing().' Pkt. für „'.$reward->title.'“.');
        }

        return redirect()->route('progress', ['tab' => 'belohnungen'])
            ->with('status', 'Gönn dir was! „'.$reward->title.'“ ist eingelöst.');
    }
}
