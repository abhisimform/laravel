<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Event::truncate();

        $rows = [];

        $counter = 0;
        for ($i = 1; $i <= 564; $i++) {
            $counter += 1;
            $rows[] = [
                'id' => (string) Str::uuid(),
                'counter' => $counter,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        $timestamp = now();
        for ($i = 1; $i <= 862; $i++) {
            $counter += 1;
            $rows[] = [
                'id' => (string) Str::uuid(),
                'counter' => $counter,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        for ($i = 1; $i <= 333; $i++) {
            $counter += 1;
            $rows[] = [
                'id' => (string) Str::uuid(),
                'counter' => $counter,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        $timestamp = now();
        for ($i = 1; $i <= 624; $i++) {
            $counter += 1;
            $rows[] = [
                'id' => (string) Str::uuid(),
                'counter' => $counter,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('events')->insert($chunk);
        }
    }
}
