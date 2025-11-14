<?php

namespace Database\Seeders;

use App\Models\Projects;
use App\Models\RequestsModel;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        Projects::factory(20)->create();
        RequestsModel::factory(10)->create();
    }
}
