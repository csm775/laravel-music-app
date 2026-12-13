<?php

namespace App\Models;

use Database\Factories\TrackFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Track extends Model
{
    /** @use HasFactory<TrackFactory> */
    use HasFactory;

    use HasUuids;

    public const GENRES = [
        'Afrobeat',
        'Azawan',
        'Blues du désert',
        'Coupé-décalé',
        'Highlife',
        'Mbalax',
        'Rap',
        'Takamba',
        'Wassoulou',
        'Autre',
    ];

    public const COUNTRIES = [
        'Burkina Faso',
        "Côte d'Ivoire",
        'Gambie',
        'Guinée',
        'Mali',
        'Mauritanie',
        'Niger',
        'Nigeria',
        'Sénégal',
        'Tchad',
        'Autre',
    ];

    protected $fillable = [
        'title',
        'artist',
        'genre',
        'country',
        'image',
        'audio',
    ];

    /**
     * L'uuid est généré automatiquement, l'id reste un entier auto-incrémenté.
     *
     * @return array<int, string>
     */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /**
     * Les URL utilisent l'uuid : /tracks/{uuid}/edit
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function playlists(): BelongsToMany
    {
        return $this->belongsToMany(Playlist::class)->withPivot('play_count');
    }
}
