<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Contracts\View\View;

class PatientReportController extends Controller
{
    public function __invoke(): View
    {
        $patients = Patient::select([
            'id',
            'gender',
            'age',
            'diagnosis',
        ])->get();

        $totalPatients = $patients->count();

        $genderStats = $patients
            ->groupBy(function (Patient $patient) {
                $gender = strtoupper((string) $patient->gender);

                return $gender !== '' ? $gender : __('ND');
            })
            ->map
            ->count()
            ->sortDesc();

        $ageBuckets = [
            '0-17'  => [0, 17],
            '18-30' => [18, 30],
            '31-45' => [31, 45],
            '46-60' => [46, 60],
            '61-75' => [61, 75],
            '75+'   => [76, 150],
        ];

        $ageStats = collect($ageBuckets)->map(function (array $bounds) use ($patients) {
            [$min, $max] = $bounds;

            return $patients->whereBetween('age', [$min, $max])->count();
        });

        $diagnosisStats = $patients
            ->groupBy(function (Patient $patient) {
                $diagnosis = trim((string) $patient->diagnosis);

                return $diagnosis !== '' ? mb_strtolower($diagnosis) : __('Non specificato');
            })
            ->map(function ($group, $diagnosis) {
                return [
                    'label' => ucfirst($diagnosis),
                    'count' => $group->count(),
                ];
            })
            ->pluck('count', 'label')
            ->sortDesc();

        $averageAge = $patients->avg('age');
        $medianAge  = $patients->median('age');
        $topDiagnosis = $diagnosisStats->keys()->first();

        return view('patients.report', [
            'totalPatients' => $totalPatients,
            'genderStats'   => $genderStats,
            'ageStats'      => $ageStats,
            'ageLabels'     => $ageStats->keys(),
            'diagnosisStats'=> $diagnosisStats,
            'averageAge'    => $averageAge ? round($averageAge, 1) : null,
            'medianAge'     => $medianAge ? round($medianAge, 1) : null,
            'topDiagnosis'  => $topDiagnosis,
        ]);
    }
}
