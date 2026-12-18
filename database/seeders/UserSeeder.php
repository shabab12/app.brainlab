<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $userOne = User::create([
           'name' => 'Osama Bassam',
           'email' => 'osama@birdsol.com',
            'role' => 'super_admin',
           'password' => bcrypt('password'),

        ]);
        $userOne->save();

        $userTwo = User::create([
           'name' => 'Mahmoud Mokhtar',
           'email' => 'mahmoud@birdsol.com',
            'role' => 'super_admin',
            'password' => bcrypt('password')
        ]);
        $userTwo->save();

        $userThree = User::create([
           'name' => 'Test Birdsol',
           'email' => 'test@birdsol.com',
           'role' => 'team_owner',
           'team_id' => 1,
           'password' => bcrypt('password')
        ]);

        $userFour = User::create([
            'name' => 'Test Counselor',
            'email' => 'counselor@birdsol.com',
            'role' => 'counselor',
            'team_id' => 1,
            'password' => bcrypt('password')
        ]);

        $userFive = User::create([
           'name' => 'Test Student',
           'email' => 'student@birdsol.com',
           'role' => 'student',
           'team_id' => 1,
           'password' => bcrypt('password'),
           'counselor_id' => 4
        ]);

    }
}
