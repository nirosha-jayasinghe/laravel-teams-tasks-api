<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Team::create(['name' => 'Default Team']);
        User::create([
            'name'=>'Admin',
            'email'=>'admin@example.com',
            'password'=>bcrypt('password'),
            'role'=>'admin',
            'team_id'=>1,
        ]);
    }
}
