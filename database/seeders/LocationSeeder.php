<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Country;
use App\Models\State;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'United States' => [
                'California' => ['Los Angeles', 'San Francisco'],
                'Texas' => ['Houston', 'Dallas'],
            ],
            'India' => [
                'Maharashtra' => ['Mumbai', 'Pune'],
                'Karnataka' => ['Bangalore'],
            ],
        ];

        foreach ($data as $countryName => $states) {
            $country = Country::create(['name' => $countryName]);

            foreach ($states as $stateName => $cities) {
                $state = State::create([
                    'country_id' => $country->id,
                    'name' => $stateName,
                ]);

                foreach ($cities as $cityName) {
                    City::create([
                        'state_id' => $state->id,
                        'name' => $cityName,
                    ]);
                }
            }
        }
    }
}
