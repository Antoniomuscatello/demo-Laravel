<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class PatientFactory extends Factory
{
    public function definition(): array
    {
        $faker = fake('it_IT');

        // Età 18–90
        $age   = $faker->numberBetween(18, 90);
        $birth = Carbon::now()->subYears($age)->subDays($faker->numberBetween(0, 364));

        // Dati clinici plausibili
        $bmi   = $faker->randomFloat(1, 18.0, 42.0);
        $hba1c = $faker->randomFloat(1, 5.2, 11.5);
        $glu   = $faker->numberBetween(70, 260);
        $sbp   = $faker->numberBetween(100, 190);
        $dbp   = $faker->numberBetween(60, 110);
        $chol  = $faker->numberBetween(120, 300);

        $therapies = ['Dieta', 'Metformina', 'Sulfaniluree', 'Insulina', 'GLP-1', 'SGLT2', 'DPP-4'];
        $gender    = $faker->randomElement(['M','F']);

        $diagnoses = [
            'Diabete tipo 1',
            'Diabete tipo 2',
            'IFG (alterata glicemia a digiuno)',
            'IGT (alterata tolleranza al glucosio)',
            'Sindrome metabolica',
        ];

        return [
            'first_name'      => $faker->firstName($gender === 'M' ? 'male' : 'female'),
            'last_name'       => $faker->lastName(),
            'gender'          => $gender,
            'fiscal_code'     => strtoupper($faker->unique()->taxId()),
            'email'           => null,
            'email_verified_at' => null,
            'password'        => null,
            'remember_token'  => null,
            'birth_date'      => $birth->toDateString(),
            'age'             => $age,
            'bmi'             => $bmi,
            'hba1c'           => $hba1c,
            'fasting_glucose' => $glu,
            'sbp'             => $sbp,
            'dbp'             => $dbp,
            'cholesterol'     => $chol,
            'smoker'          => $faker->boolean(22), // ~22% fumatori
            'therapy'         => $faker->randomElement($therapies),
            'diagnosis'       => $faker->randomElement($diagnoses),
            'last_visit_at'   => $faker->dateTimeBetween('-12 months', 'now')->format('Y-m-d'),
            'notes'           => $faker->boolean(40) ? $faker->sentence() : null,
        ];
    }
}
