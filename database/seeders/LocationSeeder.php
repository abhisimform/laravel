<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            [
                'name' => 'Home',
                'city' => 'Surat',
                'state' => 'Gujarat',
                'category' => 'family_home',
                'is_home' => true,
                'tile_color' => '#10b981',
                'notes' => 'Primary home base for personal travel records.',
            ],
            [
                'name' => 'SGVP',
                'city' => 'Ahmedabad',
                'state' => 'Gujarat',
                'category' => 'school',
                'is_home' => false,
                'tile_color' => '#0ea5e9',
                'notes' => 'School or campus visit location.',
            ],
            [
                'name' => 'Hostel',
                'city' => 'Ahmedabad',
                'state' => 'Gujarat',
                'category' => 'student_housing',
                'is_home' => false,
                'tile_color' => '#f59e0b',
                'notes' => 'Regular stay during study period.',
            ],
            [
                'name' => 'Flat',
                'city' => 'Bangalore',
                'state' => 'Karnataka',
                'category' => 'rental_home',
                'is_home' => false,
                'tile_color' => '#8b5cf6',
                'notes' => 'Shared flat used during work or long stays.',
            ],
            [
                'name' => 'PG',
                'city' => 'Bangalore',
                'state' => 'Karnataka',
                'category' => 'paying_guest',
                'is_home' => false,
                'tile_color' => '#f43f5e',
                'notes' => 'Temporary paying guest accommodation.',
            ],
            [
                'name' => 'Bangalore',
                'city' => 'Bangalore',
                'state' => 'Karnataka',
                'category' => 'city',
                'is_home' => false,
                'tile_color' => '#06b6d4',
                'notes' => 'City-level destination for longer travel tracking.',
            ],
            [
                'name' => 'Surat',
                'city' => 'Surat',
                'state' => 'Gujarat',
                'category' => 'city',
                'is_home' => false,
                'tile_color' => '#14b8a6',
                'notes' => 'City-level reference for local and intercity travel.',
            ],
        ];

        foreach ($locations as $location) {
            Location::updateOrCreate(
                ['name' => $location['name']],
                $location
            );
        }
    }
}
