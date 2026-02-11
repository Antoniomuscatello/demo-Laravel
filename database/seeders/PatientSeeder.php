<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Patient;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        Patient::factory()->count(50)->create();

        $faker = fake('it_IT');

        Patient::query()
            ->where(function ($query): void {
                $query->whereNotIn('gender', ['F', 'M'])
                    ->orWhereNull('gender');
            })
            ->cursor()
            ->each(function (Patient $patient) use ($faker): void {
                $patient->gender = $faker->randomElement(['F', 'M']);
                $patient->save();
            });
    }
}
