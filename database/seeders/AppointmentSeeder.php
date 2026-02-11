<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = fake('it_IT');
        $patients = Patient::all();

        if ($patients->isEmpty()) {
            $patients = Patient::factory()->count(15)->create();
        }

        $types = ['Controllo', 'Follow-up', 'Educazione terapeutica', 'Prima visita'];
        $locations = ['Studio 1', 'Studio 2', 'Ambulatorio A', 'Ambulatorio B'];

        $patients->each(function (Patient $patient) use ($faker, $types, $locations): void {
            $appointmentsCount = $faker->numberBetween(1, 3);

            foreach (range(1, $appointmentsCount) as $_) {
                $start = Carbon::instance($faker->dateTimeBetween('-1 month', '+2 months'));
                $status = $start->isPast() ? $faker->randomElement(['completed', 'cancelled']) : 'scheduled';

                Appointment::create([
                    'patient_id'       => $patient->id,
                    'scheduled_for'    => $start,
                    'duration_minutes' => $faker->randomElement([20, 30, 45, 60]),
                    'type'             => $faker->randomElement($types),
                    'status'           => $status,
                    'location'         => $faker->randomElement($locations),
                    'notes'            => $faker->boolean(30) ? $faker->sentence() : null,
                ]);
            }
        });
    }
}
