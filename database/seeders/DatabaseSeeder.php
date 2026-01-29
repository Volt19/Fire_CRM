<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            StageSeeder::class,
            CompanySeeder::class,
            ContactSeeder::class,
            DealSeeder::class,
            DealStageSeeder::class,
            MeetingSeeder::class,
            NoteSeeder::class,
        ]);
    }
}