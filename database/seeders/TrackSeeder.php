<?php

namespace Database\Seeders;

use App\Models\Track;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Morceaux de démonstration. Les artistes et les titres sont fictifs, les
 * pochettes (SVG) et les sons (WAV) sont générés ici : aucun fichier protégé
 * par le droit d'auteur n'est utilisé.
 */
class TrackSeeder extends Seeder
{
    private const SAMPLE_RATE = 22050;

    private const DURATION = 16;

    /** Gamme pentatonique mineure, en demi-tons. */
    private const SCALE = [0, 3, 5, 7, 10, 12, 15, 17];

    public function run(): void
    {
        if (Track::exists()) {
            return;
        }

        // titre, artiste, genre, pays, [ciel, soleil, dune claire, dune foncée], note de base (Hz), tempo
        $tracks = [
            ["Vent d'Atar", "Les Cordes de l'Adrar", 'Azawan', 'Mauritanie', ['#E9B872', '#A63D22', '#C9702F', '#5A2416'], 146.8, 100],
            ['Marché de Kaédi', 'Orchestre du Fleuve', 'Mbalax', 'Mauritanie', ['#8F3420', '#F0B04A', '#D98A3D', '#3A1710'], 196.0, 132],
            ['Piste de sel', 'Trio Tagant', 'Blues du désert', 'Mali', ['#F2DDB4', '#D2722E', '#B98A55', '#6B3A22'], 110.0, 88],
            ['Dakar minuit', 'Néné Corniche', 'Mbalax', 'Sénégal', ['#35150E', '#E9A23B', '#8F3420', '#1C0A06'], 220.0, 140],
            ['Thé trois fois', 'Baba Harmattan', 'Rap', 'Niger', ['#C9702F', '#F6E3BC', '#8F3420', '#42190F'], 130.8, 92],
            ['La route de Gao', 'Calebasse Club', 'Takamba', 'Mali', ['#DDB57C', '#7A2C1A', '#A8512C', '#4A1D12'], 164.8, 112],
            ['Pluie sur le banco', 'Kora Boréale', 'Wassoulou', 'Guinée', ['#A89274', '#F3D9A0', '#8A5A38', '#40281B'], 174.6, 96],
            ['Lagos par la dune', 'Sahara Brass Unit', 'Afrobeat', 'Nigeria', ['#F0A63C', '#FBEBC8', '#C24E27', '#6A2214'], 146.8, 120],
        ];

        $disk = Storage::disk('public');

        foreach ($tracks as $i => [$title, $artist, $genre, $country, $colors, $root, $tempo]) {
            $slug = Str::slug($title);
            $image = "tracks/images/demo-{$slug}.svg";
            $audio = "tracks/audio/demo-{$slug}.wav";

            $disk->put($image, $this->cover($colors, $i));
            $disk->put($audio, $this->melody($root, $tempo, $i));

            Track::create(compact('title', 'artist', 'genre', 'country', 'image', 'audio'));
        }
    }

    /**
     * Pochette : un soleil et ses ondes derrière des dunes.
     *
     * @param  array<int, string>  $colors
     */
    private function cover(array $colors, int $i): string
    {
        [$sky, $sun, $light, $dark] = $colors;

        $x = [280, 130, 200, 290, 110, 250, 160, 220][$i];
        $y = [170, 190, 150, 130, 200, 210, 160, 180][$i];
        $h = [250, 270, 240, 285, 255, 265, 245, 275][$i];

        $rings = '';
        foreach ([1.45, 1.9, 2.35] as $ratio) {
            $rings .= sprintf('<circle cx="%d" cy="%d" r="%d"/>', $x, $y, 62 * $ratio);
        }

        $h2 = $h + 40;
        $h3 = $h + 70;

        return <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400">
        <rect width="400" height="400" fill="{$sky}"/>
        <g fill="none" stroke="{$sun}" stroke-width="9">{$rings}</g>
        <circle cx="{$x}" cy="{$y}" r="62" fill="{$sun}"/>
        <path d="M0 {$h}C90 {$h2} 150 {$h} 230 {$h}S340 {$h2} 400 {$h}V400H0Z" fill="{$light}"/>
        <path d="M0 {$h3}C80 {$h} 170 {$h} 240 {$h2}S350 {$h3} 400 {$h2}V400H0Z" fill="{$dark}"/>
        </svg>
        SVG;
    }

    /**
     * Mélodie de cordes pincées (algorithme de Karplus-Strong), au format WAV.
     */
    private function melody(float $root, int $tempo, int $seed): string
    {
        mt_srand(1000 + $seed);

        $total = self::SAMPLE_RATE * self::DURATION;
        $mix = array_fill(0, $total, 0.0);
        $step = (int) (self::SAMPLE_RATE * 60 / $tempo / 2);
        $note = 3;

        for ($n = 0, $start = 0; $start < $total - $step; $n++, $start += $step) {
            if ($n % 8 === 0) {
                $this->pluck($mix, $start, $root / 2, 0.5, $step * 6);
            }

            if ($n % 8 !== 0 && mt_rand(0, 9) < 3) {
                continue;
            }

            $note = max(0, min(count(self::SCALE) - 1, $note + mt_rand(-2, 2)));
            $this->pluck($mix, $start, $root * 2 ** (self::SCALE[$note] / 12), 0.4, $step * 4);
        }

        $peak = max(0.001, max($mix), -min($mix));
        $fade = self::SAMPLE_RATE;
        $data = '';

        foreach ($mix as $i => $sample) {
            $volume = min(1, ($total - $i) / $fade);
            $data .= pack('v', (int) round($sample / $peak * 26000 * $volume) & 0xFFFF);
        }

        return 'RIFF'.pack('V', 36 + strlen($data)).'WAVEfmt '
            .pack('VvvVVvv', 16, 1, 1, self::SAMPLE_RATE, self::SAMPLE_RATE * 2, 2, 16)
            .'data'.pack('V', strlen($data)).$data;
    }

    /**
     * @param  array<int, float>  $mix
     */
    private function pluck(array &$mix, int $start, float $frequency, float $gain, int $length): void
    {
        $size = (int) (self::SAMPLE_RATE / $frequency);
        $string = [];

        for ($i = 0; $i < $size; $i++) {
            $string[] = mt_rand(-1000, 1000) / 1000;
        }

        $end = min($length, count($mix) - $start);

        for ($i = 0; $i < $end; $i++) {
            $p = $i % $size;
            $value = $string[$p];
            $mix[$start + $i] += $value * $gain;
            $string[$p] = 0.498 * ($value + $string[($p + 1) % $size]);
        }
    }
}
