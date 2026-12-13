<?php

namespace Tests\Feature;

use App\Models\ApiKey;
use App\Models\Track;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiKeyTest extends TestCase
{
    use RefreshDatabase;

    private function createKey(User $user): ApiKey
    {
        return $user->apiKeys()->create(['name' => 'Test', 'key' => hash('sha256', 'ma-cle')]);
    }

    public function test_key_is_hashed_and_shown_only_once(): void
    {
        $this->withoutVite();
        $this->actingAs(User::factory()->create());

        $this->post(route('api-keys.store'), ['name' => 'Mon site'])->assertRedirect(route('api-keys.index'));

        $key = session('newKey');
        $this->assertDatabaseHas('api_keys', ['name' => 'Mon site', 'key' => hash('sha256', $key)]);

        $this->get(route('api-keys.index'))->assertSee($key);
        $this->get(route('api-keys.index'))->assertDontSee($key);
    }

    public function test_user_can_rename_and_delete_a_key(): void
    {
        $user = User::factory()->create();
        $apiKey = $this->createKey($user);

        $this->actingAs($user)->put(route('api-keys.update', $apiKey), ['name' => 'Nouveau nom']);
        $this->assertSame('Nouveau nom', $apiKey->fresh()->name);

        $this->delete(route('api-keys.destroy', $apiKey));
        $this->assertModelMissing($apiKey);
    }

    public function test_user_cannot_change_the_key_of_someone_else(): void
    {
        $apiKey = $this->createKey(User::factory()->create());

        $this->actingAs(User::factory()->create());

        $this->put(route('api-keys.update', $apiKey), ['name' => 'Pirate'])->assertForbidden();
        $this->delete(route('api-keys.destroy', $apiKey))->assertForbidden();
    }

    public function test_api_refuses_a_missing_or_wrong_key(): void
    {
        $this->get('/api/playlists')->assertUnauthorized();
        $this->get('/api/playlists', ['x-api-key' => 'fausse-cle'])->assertUnauthorized();
    }

    public function test_api_returns_only_the_playlists_of_the_user(): void
    {
        $user = User::factory()->create();
        $this->createKey($user);
        $track = Track::factory()->create();
        $user->playlists()->create(['title' => 'A moi', 'slug' => 'a-moi'])->tracks()->attach($track);
        User::factory()->create()->playlists()->create(['title' => 'Pas a moi', 'slug' => 'pas-a-moi']);

        $this->get('/api/playlists', ['x-api-key' => 'ma-cle'])
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.title', 'A moi')
            ->assertJsonPath('0.tracks.0.title', $track->title);
    }
}
