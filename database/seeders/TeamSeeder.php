<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $team = [
            'name' => 'Test',
            'owner_email' => 'test@birdsol.com',
            'description' => 'Testing Team',
            'status' => 'active',
            'primary_color' => '#27AF60',
            'secondary_color' => '#2ECC70'
        ];

        Team::create($team);
    }
}
