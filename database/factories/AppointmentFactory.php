<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories.Factory<\App\Models\Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = fake('it_IT');

        $start = $faker->dateTimeBetween('-1 month', '+2 months');
        $duration = $faker->randomElement([20, 30, 45, 60]);
        $types = ['Controllo', 'Visita diabetologica', 'Esami follow-up', 'Educazione terapeutica'];
        $locations = ['Studio 1', 'Studio 2', 'Ambulatorio A', 'Ambulatorio B'];
        $statuses = ['scheduled', 'completed', 'cancelled'];

        return [
            'patient_id'        => Patient::factory(),
            'scheduled_for'     => $start,
            'duration_minutes'  => $duration,
            'type'              => $faker->randomElement($types),
            'status'            => $faker->randomElement($statuses),
            'location'          => $faker->randomElement($locations),
            'notes'             => $faker->boolean(30) ? $faker->sentence() : null,
        ];
    }
}
