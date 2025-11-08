<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::factory(10)->create(); // 10 utilisateurs
        Ticket::factory(100)
              ->recycle($users) // Assigne les tickets aux utilisateurs existants
              ->create();
    }
}