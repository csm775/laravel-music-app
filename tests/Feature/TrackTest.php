<?php

namespace Tests\Feature;

use App\Models\Track;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TrackTest extends TestCase
{
    use RefreshDatabase;

    /** Image d'un pixel, pour ne pas dépendre de l'extension GD. */
    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
    }

    private function admin(): User
    {
        return User::factory()->create(['admin' => true]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function fields(array $overrides = []): array
    {
        return [
            'title' => 'Vent de sable',
            'artist' => 'Trio Tagant',
            'genre' => 'Azawan',
            'country' => 'Mauritanie',
            ...$overrides,
        ];
    }

    public function test_guests_see_the_tracks_sorted_by_title(): void
    {
        Track::factory()->create(['title' => 'Piste']);
        Track::factory()->create(['title' => 'Aube']);

        $this->get(route('index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Track/Index')
                ->has('tracks', 2)
                ->where('tracks.0.title', 'Aube')
                ->where('isAdmin', false));
    }

    public function test_only_admins_can_manage_tracks(): void
    {
        $track = Track::factory()->create();

        $this->get(route('tracks.create'))->assertRedirect(route('login'));
        $this->delete(route('tracks.destroy', $track))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create());

        $this->get(route('tracks.create'))->assertForbidden();
        $this->post(route('tracks.store'), $this->fields())->assertForbidden();
        $this->get(route('tracks.edit', $track))->assertForbidden();
        $this->put(route('tracks.update', $track), $this->fields())->assertForbidden();
        $this->delete(route('tracks.destroy', $track))->assertForbidden();

        $this->assertModelExists($track);
    }

    public function test_admin_can_create_a_track(): void
    {
        $this->actingAs($this->admin())
            ->post(route('tracks.store'), $this->fields([
                'image' => UploadedFile::fake()->createWithContent('pochette.png', base64_decode(self::PNG)),
                'audio' => UploadedFile::fake()->create('son.mp3', 500, 'audio/mpeg'),
            ]))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('index'));

        $track = Track::sole();

        $this->assertSame('Vent de sable', $track->title);
        $this->assertNotNull($track->uuid);
        Storage::disk('public')->assertExists([$track->image, $track->audio]);
    }

    public function test_track_creation_is_validated(): void
    {
        $this->actingAs($this->admin())
            ->post(route('tracks.store'), $this->fields([
                'title' => '',
                'genre' => 'Inconnu',
                'image' => UploadedFile::fake()->create('document.pdf', 10, 'application/pdf'),
            ]))
            ->assertSessionHasErrors(['title', 'genre', 'image', 'audio']);

        $this->assertDatabaseEmpty('tracks');
    }

    public function test_admin_can_update_a_track(): void
    {
        $track = Track::factory()->create();

        $this->actingAs($this->admin())
            ->put(route('tracks.update', $track), $this->fields())
            ->assertRedirect(route('index'));

        $this->assertDatabaseHas('tracks', ['id' => $track->id, ...$this->fields()]);
    }

    public function test_admin_can_delete_a_track(): void
    {
        $track = Track::factory()->create();
        Storage::disk('public')->put($track->image, 'image');
        Storage::disk('public')->put($track->audio, 'audio');

        $this->actingAs($this->admin())
            ->delete(route('tracks.destroy', $track))
            ->assertRedirect(route('index'));

        $this->assertModelMissing($track);
        Storage::disk('public')->assertMissing([$track->image, $track->audio]);
    }
}
