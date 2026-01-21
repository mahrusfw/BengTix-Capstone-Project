<?php

namespace Database\Seeders;

use App\Models\TicketType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TicketTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ticketTypes = [
            ['name' => 'Regular'],
            ['name' => 'VIP'],
            ['name' => 'Premium'],
            ['name' => 'Early Bird'],
        ];

        foreach ($ticketTypes as $type) {
            TicketType::firstOrCreate(['name' => $type['name']]);
        }
    }
}
