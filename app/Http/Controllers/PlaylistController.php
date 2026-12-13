<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class PlaylistController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Playlist/Index', [
            'playlists' => $request->user()->playlists()->withCount('tracks')->latest()->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Playlist/Create', [
            'tracks' => Track::orderBy('title')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate($this->rules());
        $trackIds = $this->getTrackIds($request->tracks);

        $playlist = $request->user()->playlists()->create([
            'title' => $request->title,
            // Deux playlists peuvent avoir le même titre, donc on ajoute une partie aléatoire
            'slug' => Str::slug($request->title.' '.Str::random(6)),
        ]);
        $playlist->tracks()->attach($trackIds);

        return redirect()->route('playlists.show', $playlist)->banner('Playlist créée.');
    }

    public function show(Request $request, Playlist $playlist)
    {
        $this->checkOwner($request, $playlist);

        return Inertia::render('Playlist/Show', [
            'playlist' => $playlist->load('tracks'),
        ]);
    }

    public function edit(Request $request, Playlist $playlist)
    {
        $this->checkOwner($request, $playlist);

        return Inertia::render('Playlist/Edit', [
            'playlist' => $playlist->load('tracks'),
            'tracks' => Track::orderBy('title')->get(),
        ]);
    }

    public function update(Request $request, Playlist $playlist)
    {
        $this->checkOwner($request, $playlist);

        $request->validate($this->rules());
        $trackIds = $this->getTrackIds($request->tracks);

        $playlist->update(['title' => $request->title]);
        // sync garde le play_count des morceaux qui restent dans la playlist
        $playlist->tracks()->sync($trackIds);

        return redirect()->route('playlists.show', $playlist)->banner('Playlist modifiée.');
    }

    public function destroy(Request $request, Playlist $playlist)
    {
        $this->checkOwner($request, $playlist);

        $playlist->delete();

        return redirect()->route('playlists.index')->banner('Playlist supprimée.');
    }

    // Appelée à chaque fois qu'un morceau de la playlist est lancé
    public function play(Request $request, Playlist $playlist, Track $track)
    {
        $this->checkOwner($request, $playlist);

        $track = $playlist->tracks()->findOrFail($track->id);
        $playlist->tracks()->updateExistingPivot($track->id, [
            'play_count' => $track->pivot->play_count + 1,
        ]);

        return back();
    }

    private function checkOwner(Request $request, Playlist $playlist)
    {
        abort_if($playlist->user_id !== $request->user()->id, 403);
    }

    private function rules()
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'tracks' => ['required', 'array'],
            'tracks.*' => ['required', 'string', 'distinct'],
        ];
    }

    // Une seule requête pour tous les morceaux (exists sur tracks.* en ferait une par morceau)
    private function getTrackIds(array $uuids)
    {
        $ids = Track::whereIn('uuid', $uuids)->pluck('id');

        if ($ids->count() !== count($uuids)) {
            throw ValidationException::withMessages([
                'tracks' => "Un des morceaux choisis n'existe pas.",
            ]);
        }

        return $ids;
    }
}
