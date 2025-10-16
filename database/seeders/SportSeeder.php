<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sport;

class SportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sports = [
            [
                'name' => 'Football',
                'description' => 'Association football, commonly known as football or soccer',
                'icon' => 'fa-futbol',
                'min_players' => 2,
                'max_players' => 22,
                'duration_minutes' => 90,
                'is_active' => true
            ],
            [
                'name' => 'Basketball',
                'description' => 'Team sport played on a court with hoops',
                'icon' => 'fa-basketball-ball',
                'min_players' => 2,
                'max_players' => 10,
                'duration_minutes' => 60,
                'is_active' => true
            ],
            [
                'name' => 'Tennis',
                'description' => 'Racket sport played individually or in doubles',
                'icon' => 'fa-table-tennis',
                'min_players' => 2,
                'max_players' => 4,
                'duration_minutes' => 60,
                'is_active' => true
            ],
            [
                'name' => 'Cricket',
                'description' => 'Bat-and-ball game played between two teams',
                'icon' => 'fa-baseball-ball',
                'min_players' => 2,
                'max_players' => 22,
                'duration_minutes' => 180,
                'is_active' => true
            ],
            [
                'name' => 'Badminton',
                'description' => 'Racquet sport played with shuttlecocks',
                'icon' => 'fa-shuttlecock',
                'min_players' => 2,
                'max_players' => 4,
                'duration_minutes' => 45,
                'is_active' => true
            ],
            [
                'name' => 'Volleyball',
                'description' => 'Team sport played with a net',
                'icon' => 'fa-volleyball-ball',
                'min_players' => 6,
                'max_players' => 12,
                'duration_minutes' => 60,
                'is_active' => true
            ]
        ];

        foreach ($sports as $sport) {
            Sport::create($sport);
        }
    }
}
