<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Vehicle::query()->delete();

        $faker = Faker::create('id_ID');
        $userIds = User::pluck('id')->all();

        $vehicleData = [
            'Mobil' => [
                ['merk' => 'Toyota', 'model' => 'Hilux Double Cabin', 'capacity' => '5 Orang'],
                ['merk' => 'Mitsubishi', 'model' => 'Pajero Sport', 'capacity' => '7 Orang'],
                ['merk' => 'Toyota', 'model' => 'Kijang Innova', 'capacity' => '7 Orang'],
            ],
            'Truk' => [
                ['merk' => 'Mitsubishi', 'model' => 'Fuso Canter FE 74', 'capacity' => '8 Ton'],
                ['merk' => 'Isuzu', 'model' => 'ELF NMR 71', 'capacity' => '5 Ton'],
                ['merk' => 'Hino', 'model' => 'Dutro 130 HD', 'capacity' => '8.25 Ton'],
            ],
            'Alat Berat' => [
                ['merk' => 'Caterpillar', 'model' => '320D Excavator', 'capacity' => '20 Ton'],
                ['merk' => 'Komatsu', 'model' => 'PC200-8M0', 'capacity' => '21 Ton'],
                ['merk' => 'Hitachi', 'model' => 'ZAXIS 210', 'capacity' => '21 Ton'],
            ],
        ];

        for ($i = 0; $i < 15; $i++) {
            $vehicleType = $faker->randomElement(['Mobil', 'Truk', 'Alat Berat']);
            $specificVehicle = $faker->randomElement($vehicleData[$vehicleType]);

            Vehicle::create([
                'name' => $specificVehicle['merk'] . ' ' . $specificVehicle['model'],
                'vehicle_type' => $vehicleType,
                'merk' => $specificVehicle['merk'],
                'model' => $specificVehicle['model'],
                'license_plate' => 'BM ' . $faker->unique()->numberBetween(1000, 9999) . ' ' . $faker->randomLetter() . $faker->randomLetter(),
                'purchase_year' => $faker->year(),
                'capacity' => $specificVehicle['capacity'],
                'vehicle_license' => 'STNK-' . $faker->unique()->numerify('##########'),
                'license_expiry_date' => $faker->dateTimeBetween('+1 year', '+5 years')->format('Y-m-d'),
                'vehicle_identity_number' => $faker->unique()->bothify('?#?#?#?#??######'),
                'engine_number' => $faker->unique()->bothify('??#########'),
                'tax_due_date' => $faker->dateTimeBetween('+3 months', '+1 year')->format('Y-m-d'),
                'notes' => $faker->optional()->sentence(),
                'docs_path' => null,
                // Assign PIC secara acak, dengan kemungkinan 1/5 untuk menjadi NULL
                'pic_user_id' => $faker->optional(0.8, null)->randomElement($userIds),
            ]);
        }
    }
}
