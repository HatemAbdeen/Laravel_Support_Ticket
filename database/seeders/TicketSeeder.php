<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Label;
use App\Models\Priority;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('role', 'user')->first();
        $agent = User::where('role', 'agent')->first();

        for ($i = 1; $i <= 10; $i++) {
            $ticket = Ticket::create([
                'title' => "Sample Ticket #$i",
                'description' => 'This is a sample support ticket for testing.',
                'user_id' => $user->id,
                'agent_id' => $agent->id,
                'status_id' => Status::inRandomOrder()->first()->id,
                'priority_id' => Priority::inRandomOrder()->first()->id,
            ]);

            // إرفاق فئة وعلامة عشوائية
            $ticket->categories()->sync([Category::inRandomOrder()->first()->id]);
            $ticket->labels()->sync([Label::inRandomOrder()->first()->id]);
        }
    }
}
