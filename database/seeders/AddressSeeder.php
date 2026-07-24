<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class AddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $users = User::take(8)->get();

        $titles = ['Home', 'Office', 'PG', 'Apartment', 'Villa'];

        $count = 68; // 15–20 addresses

        for ($i = 0; $i < $count; $i++) {

            $user = $users->random();

            Address::create([
                'user_id' => $user->id,
                'title' => $faker->randomElement($titles),

                'full_name' => $faker->name,
                'phone' => $faker->numerify('##########'),

                'address_line_1' => $faker->streetAddress,
                'address_line_2' => $faker->secondaryAddress,

                'city' => $faker->city,
                'state' => $faker->state,
                'country' => $faker->country,

                'postal_code' => $faker->postcode,

                'is_default' => $faker->boolean(20), // 20% chance default
            ]);
        }
    }
}
