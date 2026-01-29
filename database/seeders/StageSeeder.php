<?php

namespace Database\Seeders;

use App\Models\Stage;
use Illuminate\Database\Seeder;

class StageSeeder extends Seeder
{
    public function run(): void
    {
        $stages = [
            ['stage' => 'lead', 'order_index' => 1],
            ['stage' => 'qualified', 'order_index' => 2],
            ['stage' => 'proposal', 'order_index' => 3],
            ['stage' => 'won', 'order_index' => 4],
            ['stage' => 'lost', 'order_index' => 5],
        ];

        foreach ($stages as $stage) {
            Stage::create($stage);
        }
    }
}