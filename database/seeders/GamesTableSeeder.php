<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Opponent;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class GamesTableSeeder extends Seeder
{
    public function run(): void
    {
        $season = '2026/2027';

        $firstTeam = Team::where('category', 'Prima Squadra')
            ->where('season', $season)
            ->firstOrFail();

        $opponents = Opponent::where('category', 'Prima Squadra')
            ->orderBy('name')
            ->take(15)
            ->get();

        if ($opponents->count() < 15) {
            throw new \Exception('Servono almeno 15 avversarie Prima Squadra per creare il calendario.');
        }

        /*
        |--------------------------------------------------------------------------
        | Campionato - Andata
        |--------------------------------------------------------------------------
        | 15 partite, ogni sabato da fine agosto a metà dicembre
        */

        $andataStartDate = Carbon::create(2026, 8, 29, 15, 0);

        foreach ($opponents as $index => $opponent) {
            $playedAt = $andataStartDate->copy()->addWeeks($index);

            Game::updateOrCreate(
                [
                    'team_id' => $firstTeam->id,
                    'opponent_id' => $opponent->id,
                    'played_at' => $playedAt,
                    'competition' => 'Campionato',
                ],
                [
                    'phase' => 'Andata',
                    'location' => $index % 2 === 0 ? 'Centro Sportivo Bologna FC' : $opponent->city,
                    'is_home' => $index % 2 === 0,
                    'team_score' => random_int(0,3),
                    'opponent_score' => random_int(0,3),
                    'status' => 'played',
                    'notes' => null,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Campionato - Ritorno
        |--------------------------------------------------------------------------
        | 15 partite, ogni sabato da metà gennaio fino a chiusura campionato
        */

        $ritornoStartDate = Carbon::create(2027, 1, 16, 15, 0);

        foreach ($opponents as $index => $opponent) {
            $playedAt = $ritornoStartDate->copy()->addWeeks($index);

            Game::updateOrCreate(
                [
                    'team_id' => $firstTeam->id,
                    'opponent_id' => $opponent->id,
                    'played_at' => $playedAt,
                    'competition' => 'Campionato',
                ],
                [
                    'phase' => 'Ritorno',
                    'location' => $index % 2 === 0 ? $opponent->city : 'Centro Sportivo Bologna FC',
                    'is_home' => $index % 2 !== 0,
                    'team_score' => null,
                    'opponent_score' => null,
                    'status' => 'scheduled',
                    'notes' => null,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Coppa Italia
        |--------------------------------------------------------------------------
        | Gironi, Ottavi, Quarti, Semifinale, Finale
        */

        $cupGames = [
            /* [
                'phase' => 'Gironi',
                'opponent' => $opponents[0],
                'played_at' => Carbon::create(2026, 9, 9, 20, 30),
                'is_home' => true,
            ],
            [
                'phase' => 'Gironi',
                'opponent' => $opponents[1],
                'played_at' => Carbon::create(2026, 10, 7, 20, 30),
                'is_home' => false,
            ],
            [
                'phase' => 'Gironi',
                'opponent' => $opponents[2],
                'played_at' => Carbon::create(2026, 11, 4, 20, 30),
                'is_home' => true,
            ], */
            [
                'phase' => 'Ottavi',
                'opponent' => $opponents[3],
                'played_at' => Carbon::create(2027, 1, 6, 20, 30),
                'is_home' => true,
            ],
            [
                'phase' => 'Quarti',
                'opponent' => $opponents[4],
                'played_at' => Carbon::create(2027, 2, 10, 20, 30),
                'is_home' => false,
            ],
            [
                'phase' => 'Semifinale',
                'opponent' => $opponents[5],
                'played_at' => Carbon::create(2027, 3, 17, 20, 30),
                'is_home' => true,
            ],
            [
                'phase' => 'Finale',
                'opponent' => $opponents[6],
                'played_at' => Carbon::create(2027, 5, 22, 20, 45),
                'is_home' => false,
            ],
        ];

        foreach ($cupGames as $cupGame) {
            Game::updateOrCreate(
                [
                    'team_id' => $firstTeam->id,
                    'opponent_id' => $cupGame['opponent']->id,
                    'played_at' => $cupGame['played_at'],
                    'competition' => 'Coppa Italia',
                ],
                [
                    'phase' => $cupGame['phase'],
                    'location' => $cupGame['is_home']
                        ? 'Centro Sportivo Bologna FC'
                        : $cupGame['opponent']->city,
                    'is_home' => $cupGame['is_home'],
                    'team_score' => null,
                    'opponent_score' => null,
                    'status' => 'scheduled',
                    'notes' => null,
                ]
            );
        }
    }
}
