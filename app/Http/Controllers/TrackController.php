<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class TrackController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Track/Index', [
            'tracks' => Track::orderBy('title')->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Track/Create', [
            'genres' => Track::GENRES,
            'countries' => Track::COUNTRIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            ...$this->rules(),
            'image' => ['required', 'image', 'max:5120'],
            'audio' => ['required', 'file', 'mimes:mp3,mpga,wav,ogg', 'max:20480'],
        ]);

        $validated['image'] = $request->file('image')->store('tracks/images', 'public');
        $validated['audio'] = $request->file('audio')->store('tracks/audio', 'public');

        $track = Track::create($validated);

        return redirect()->route('index')->banner("« {$track->title} » a été ajouté.");
    }

    public function edit(Track $track): Response
    {
        return Inertia::render('Track/Edit', [
            'track' => $track,
            'genres' => Track::GENRES,
            'countries' => Track::COUNTRIES,
        ]);
    }

    public function update(Request $request, Track $track): RedirectResponse
    {
        $track->update($request->validate($this->rules()));

        return redirect()->route('index')->banner("« {$track->title} » a été modifié.");
    }

    public function destroy(Track $track): RedirectResponse
    {
        $track->delete();

        Storage::disk('public')->delete([$track->image, $track->audio]);

        return redirect()->route('index')->banner("« {$track->title} » a été supprimé.");
    }

    /**
     * Règles communes à la création et à la modification.
     *
     * @return array<string, array<int, mixed>>
     */
    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'max:255'],
            'genre' => ['required', Rule::in(Track::GENRES)],
            'country' => ['required', Rule::in(Track::COUNTRIES)],
        ];
    }
}
