<?php

namespace Database\Seeders;

use App\Models\SeatType;
use Illuminate\Database\Seeder;

class SeatTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ----- SEAT TYPES -----

        SeatType::firstOrCreate(
            ['name' => 'Standard'],
            ['base_price' => 3.00]
        );

        SeatType::firstOrCreate(
            ['name' => 'VIP'],
            ['base_price' => 6.00]
        );

        SeatType::firstOrCreate(
            ['name' => 'Premium'],
            ['base_price' => 9.00]
        );
    }
}
