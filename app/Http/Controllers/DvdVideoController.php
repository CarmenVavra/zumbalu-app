<?php

namespace App\Http\Controllers;

use App\Enums\Difficulty;
use App\Http\Requests\DvdVideoIndexRequest;
use App\Http\Requests\DvdVideoRequest;
use App\Models\DvdVideo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DvdVideoController extends Controller
{
    public function index(DvdVideoIndexRequest $request): View
    {
        return $this->catalog($request);
    }

    public function create(DvdVideoIndexRequest $request): View
    {
        $editing = new DvdVideo(['difficulty' => Difficulty::Medium, 'estimated_minutes' => 15]);

        return $this->catalog($request, $editing);
    }

    public function store(DvdVideoRequest $request): RedirectResponse
    {
        $user = $request->user();
        $video = new DvdVideo($request->validated());
        $video->sort_order = (int) $user->dvdVideos()->max('sort_order') + 1;
        $user->dvdVideos()->save($video);

        return redirect()->route('dvds.index')->with('status', '„'.$video->title.'“ ist jetzt in deinem Katalog.');
    }

    public function edit(DvdVideoIndexRequest $request, DvdVideo $video): View
    {
        return $this->catalog($request, $video);
    }

    public function update(DvdVideoRequest $request, DvdVideo $video): RedirectResponse
    {
        $video->update($request->validated());

        return redirect()->route('dvds.index')->with('status', 'Gespeichert – „'.$video->title.'“ ist aktualisiert.');
    }

    /**
     * Soft delete: sessions and minutes stay in the history.
     */
    public function destroy(DvdVideo $video): RedirectResponse
    {
        $title = $video->title;
        $video->delete();

        return redirect()->route('dvds.index')->with('status', '„'.$title.'“ wurde aus deinem Katalog entfernt. Deine Minuten bleiben erhalten.');
    }

    private function catalog(DvdVideoIndexRequest $request, ?DvdVideo $editing = null): View
    {
        $user = $request->user();
        $search = $request->search();
        $difficulty = $request->difficulty();
        $sort = $request->sort();

        $query = $user->dvdVideos()->withStats()->search($search);
        if ($difficulty) {
            $query->where('difficulty', $difficulty->value);
        }

        match ($sort) {
            'most' => $query->orderByDesc('finished_sessions_count')->orderBy('title'),
            'title' => $query->orderBy('title'),
            default => $query->orderByRaw('last_danced_at IS NULL')->orderByDesc('last_danced_at')->orderBy('sort_order'),
        };

        $videos = $query->get();
        $counts = $user->dvdVideos()
            ->toBase()
            ->selectRaw('difficulty, COUNT(*) as aggregate')
            ->groupBy('difficulty')
            ->pluck('aggregate', 'difficulty');
        $totalCount = (int) $counts->sum();
        $difficulties = Difficulty::cases();
        $sorts = DvdVideoIndexRequest::SORTS;

        return view('dvds.index', compact(
            'videos',
            'search',
            'difficulty',
            'sort',
            'sorts',
            'counts',
            'totalCount',
            'difficulties',
            'editing',
        ));
    }
}
