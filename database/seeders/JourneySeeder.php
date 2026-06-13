<?php

namespace Database\Seeders;

use App\Models\Journey;
use Illuminate\Database\Seeder;
use RuntimeException;

class JourneySeeder extends Seeder
{
    public function run(): void
    {
        $journeys = $this->loadFromJson(base_path('journeys_202606041130.json'));

        Journey::unguarded(function () use ($journeys) {
            foreach ($journeys as $journey) {
                Journey::withTrashed()->updateOrCreate(
                    ['id' => $journey['id']],
                    $journey
                );
            }
        });
    }

    private function loadFromJson(string $path): array
    {
        if (! is_file($path)) {
            throw new RuntimeException("Journey data file not found: {$path}");
        }

        $data = json_decode(file_get_contents($path), true);

        if (! is_array($data)) {
            throw new RuntimeException("Invalid journey data file: {$path}");
        }

        $journeys = $data['select * from journeys'] ?? null;

        if (! is_array($journeys)) {
            throw new RuntimeException("Journey records missing in: {$path}");
        }

        return $journeys;
    }
}
