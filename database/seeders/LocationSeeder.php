<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;
use RuntimeException;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = $this->loadFromJson(base_path('locations_202605271023.json'));

        Location::unguarded(function () use ($locations) {
            foreach ($locations as $location) {
                Location::withTrashed()->updateOrCreate(
                    ['id' => $location['id']],
                    $location
                );
            }
        });
    }

    private function loadFromJson(string $path): array
    {
        if (! is_file($path)) {
            throw new RuntimeException("Location data file not found: {$path}");
        }

        $data = json_decode(file_get_contents($path), true);

        if (! is_array($data)) {
            throw new RuntimeException("Invalid location data file: {$path}");
        }

        $locations = $data['select * from locations'] ?? null;

        if (! is_array($locations)) {
            throw new RuntimeException("Location records missing in: {$path}");
        }

        return $locations;
    }
}
