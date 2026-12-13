<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ApiKeyController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('ApiKey/Index', [
            'apiKeys' => $request->user()->apiKeys()->latest()->get(),
            // Présente seulement juste après la création
            'newKey' => session('newKey'),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate(['name' => ['required', 'string', 'max:255']]);

        $key = Str::random(40);

        // On enregistre seulement la version hashée de la clé
        $request->user()->apiKeys()->create([
            'name' => $request->name,
            'key' => hash('sha256', $key),
        ]);

        return redirect()->route('api-keys.index')->with('newKey', $key);
    }

    public function update(Request $request, ApiKey $apiKey)
    {
        abort_if($apiKey->user_id !== $request->user()->id, 403);

        $request->validate(['name' => ['required', 'string', 'max:255']]);

        $apiKey->update(['name' => $request->name]);

        return redirect()->route('api-keys.index')->banner('Clé API modifiée.');
    }

    public function destroy(Request $request, ApiKey $apiKey)
    {
        abort_if($apiKey->user_id !== $request->user()->id, 403);

        $apiKey->delete();

        return redirect()->route('api-keys.index')->banner('Clé API supprimée.');
    }
}
