<?php

namespace Tests\Feature;

use App\Models\Playlist;
use App\Models\Track;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlaylistTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function createPlaylist(User $user): Playlist
    {
        return $user->playlists()->create(['title' => 'Ma playlist', 'slug' => 'ma-playlist']);
    }

    public function test_guest_cannot_see_playlists(): void
    {
        $this->get(route('playlists.index'))->assertRedirect(route('login'));
    }

    public function test_user_can_create_a_playlist(): void
    {
        $user = User::factory()->create();
        $tracks = Track::factory(2)->create();

        $this->actingAs($user)
            ->post(route('playlists.store'), ['title' => 'Route de nuit', 'tracks' => $tracks->pluck('uuid')->all()])
            ->assertSessionHasNoErrors();

        $playlist = $user->playlists()->first();
        $this->assertSame('Route de nuit', $playlist->title);
        $this->assertSame(2, $playlist->tracks()->count());

        $this->get(route('playlists.index'))->assertOk();
        $this->get(route('playlists.show', $playlist))->assertOk();
        $this->get(route('playlists.edit', $playlist))->assertOk();
    }

    public function test_playlist_needs_existing_tracks(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('playlists.store'), ['title' => 'Vide', 'tracks' => []])->assertSessionHasErrors('tracks');
        $this->post(route('playlists.store'), ['title' => 'Faux', 'tracks' => ['inconnu']])->assertSessionHasErrors('tracks');

        $this->assertDatabaseEmpty('playlists');
    }

    public function test_update_keeps_the_play_count(): void
    {
        $user = User::factory()->create();
        $playlist = $this->createPlaylist($user);
        [$first, $second] = Track::factory(2)->create();
        $playlist->tracks()->attach($first);

        $this->actingAs($user)->post(route('playlists.play', [$playlist, $first]))->assertRedirect();
        $this->put(route('playlists.update', $playlist), ['title' => 'Nouveau titre', 'tracks' => [$first->uuid, $second->uuid]])
            ->assertRedirect(route('playlists.show', $playlist));

        $this->assertDatabaseHas('playlists', ['title' => 'Nouveau titre']);
        $this->assertDatabaseHas('playlist_track', ['track_id' => $first->id, 'play_count' => 1]);
        $this->assertDatabaseHas('playlist_track', ['track_id' => $second->id, 'play_count' => 0]);
    }

    public function test_user_can_delete_a_playlist(): void
    {
        $user = User::factory()->create();
        $playlist = $this->createPlaylist($user);

        $this->actingAs($user)
            ->delete(route('playlists.destroy', $playlist))
            ->assertRedirect(route('playlists.index'));

        $this->assertModelMissing($playlist);
    }

    public function test_user_cannot_access_the_playlist_of_someone_else(): void
    {
        $playlist = $this->createPlaylist(User::factory()->create());
        $track = Track::factory()->create();

        $this->actingAs(User::factory()->create());

        $this->get(route('playlists.show', $playlist))->assertForbidden();
        $this->get(route('playlists.edit', $playlist))->assertForbidden();
        $this->put(route('playlists.update', $playlist), [])->assertForbidden();
        $this->delete(route('playlists.destroy', $playlist))->assertForbidden();
        $this->post(route('playlists.play', [$playlist, $track]))->assertForbidden();
    }
}
