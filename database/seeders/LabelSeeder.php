<?php

namespace Database\Seeders;

use App\Models\Label;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LabelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $labels = ['Urgent', 'Follow Up', 'Bug', 'Feature Request'];
        foreach ($labels as $label) {
            Label::create(['name' => $label]);
        }
    }
}
