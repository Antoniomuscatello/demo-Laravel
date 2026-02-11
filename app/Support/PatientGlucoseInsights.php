<?php

namespace App\Support;

use App\Models\Patient;
use Faker\Factory as FakerFactory;

class PatientGlucoseInsights
{
    /**
     * Build a fake-but-plausible analytics snapshot for the given patient.
     * The values are deterministically generated from the patient's identifier
     * so that the UI remains stable between page loads.
     */
    public static function make(Patient $patient): array
    {
        $seed = crc32((string) ($patient->fiscal_code ?? $patient->id));
        $faker = FakerFactory::create('it_IT');
        $faker->seed($seed);

        $sensorMean = $faker->numberBetween(130, 210);
        $sensorStd  = $faker->numberBetween(35, 70);
        $gmi        = round($faker->randomFloat(1, 6.0, 8.8), 1);
        $cv         = round(($sensorStd / max($sensorMean, 1)) * 100, 1);

        $timeBuckets = [
            'very_low'  => $faker->numberBetween(1, 5),
            'low'       => $faker->numberBetween(8, 22),
            'in_range'  => $faker->numberBetween(45, 65),
            'high'      => $faker->numberBetween(8, 18),
            'very_high' => $faker->numberBetween(2, 10),
        ];

        $bucketSum = array_sum($timeBuckets);
        $timeInRange = array_map(static function (int $value) use ($bucketSum): int {
            return (int) round(($value / $bucketSum) * 100);
        }, $timeBuckets);

        $diff = 100 - array_sum($timeInRange);
        $timeInRange['in_range'] = max(0, $timeInRange['in_range'] + $diff);

        $totalInsulin = round($faker->randomFloat(1, 40, 85), 1);
        $bolusShare   = $faker->numberBetween(45, 65);
        $bolusUnits   = round($totalInsulin * ($bolusShare / 100), 1);
        $basalUnits   = round($totalInsulin - $bolusUnits, 1);

        $smartGuardUsage = $faker->numberBetween(70, 97);
        $sensorUsage     = $faker->numberBetween(72, 98);

        $episodes = static function (int $min, int $max) use ($faker): array {
            return [
                'pre'  => $faker->numberBetween($min, $max),
                'post' => $faker->numberBetween($min, $max),
            ];
        };

        $episodeBuckets = [
            'breakfast' => $episodes(0, 3),
            'lunch'     => $episodes(0, 5),
            'dinner'    => $episodes(0, 7),
            'night'     => $episodes(0, 4),
        ];

        $hyperEpisodes = [];
        foreach (array_keys($episodeBuckets) as $slot) {
            $hyperEpisodes[$slot] = [
                'pre'  => $faker->numberBetween(0, 8),
                'post' => $faker->numberBetween(0, 10),
            ];
        }

        $chartData = self::buildChartSeries($faker, $sensorMean);
        $clinicalReport = is_array($patient->clinical_report) ? $patient->clinical_report : [];
        $diabetesReport = self::buildDiabetesReport($faker, $patient, $clinicalReport);

        return [
            'report_generated_at' => now()->format('d/m/Y'),
            'glucose_overview' => [
                'sensor_average' => $sensorMean,
                'sensor_std_dev' => $sensorStd,
                'gmi'            => $gmi,
                'cv'             => $cv,
            ],
            'time_in_range' => $timeInRange,
            'insulin' => [
                'total'        => $totalInsulin,
                'bolus'        => $bolusUnits,
                'basal'        => $basalUnits,
                'bolus_share'  => $bolusShare,
                'auto_correction' => round($bolusUnits * $faker->randomFloat(2, 0.35, 0.6), 1),
            ],
            'device_usage' => [
                'sensor'     => $sensorUsage,
                'smartguard' => $smartGuardUsage,
                'change_set_days' => round($faker->randomFloat(1, 3.8, 5.2), 1),
                'change_reservoir_days' => round($faker->randomFloat(1, 3.8, 5.2), 1),
            ],
            'episodes' => [
                'hypoglycemia' => $episodeBuckets,
                'hyperglycemia' => $hyperEpisodes,
            ],
            'chart' => $chartData,
            'device_settings' => [
                'target'          => $faker->numberBetween(90, 120),
                'active_insulin'  => $faker->numberBetween(2, 5),
                'carb_ratio'      => $faker->numberBetween(7, 12),
                'sensitivity'     => $faker->numberBetween(35, 60),
                'basal_profile'   => $faker->numberBetween(20, 30),
            ],
            'diabetes_report' => $diabetesReport,
        ];
    }

    protected static function buildChartSeries($faker, int $sensorMean): array
    {
        $labels       = [];
        $medianSeries = [];
        $p25Series    = [];
        $p75Series    = [];
        $p05Series    = [];
        $p95Series    = [];
        $hypoMarkers  = [];
        $hyperMarkers = [];

        $phaseShift = $faker->randomFloat(2, 0.1, 0.9);
        $amplitude  = $faker->numberBetween(18, 35);
        $noiseRange = $faker->numberBetween(6, 12);

        for ($hour = 0; $hour < 24; $hour++) {
            $labels[] = str_pad((string) $hour, 2, '0', STR_PAD_LEFT) . ':00';
            $baseline = $sensorMean + sin((($hour / 24) + $phaseShift) * 2 * pi()) * $amplitude;
            $median   = round($baseline + $faker->numberBetween(-$noiseRange, $noiseRange), 0);
            $median   = max(55, min(320, $median));

            $spreadInner = $faker->numberBetween(12, 26);
            $spreadOuter = $faker->numberBetween(24, 45);

            $p25 = max(40, $median - $spreadInner);
            $p75 = min(340, $median + $spreadInner);
            $p05 = max(40, $p25 - $spreadOuter);
            $p95 = min(360, $p75 + $spreadOuter);

            $medianSeries[] = $median;
            $p25Series[]    = $p25;
            $p75Series[]    = $p75;
            $p05Series[]    = $p05;
            $p95Series[]    = $p95;

            $hypoMarkers[]  = $median < 70 ? $median : null;
            $hyperMarkers[] = $median > 250 ? $median : null;
        }

        return [
            'labels' => $labels,
            'median' => $medianSeries,
            'p25'    => $p25Series,
            'p75'    => $p75Series,
            'p05'    => $p05Series,
            'p95'    => $p95Series,
            'hypo_markers'  => $hypoMarkers,
            'hyper_markers' => $hyperMarkers,
        ];
    }

    /**
     * Create a deterministic but realistic-looking diabetes clinical report.
     *
     * @param \Faker\Generator $faker
     * @return array<string,mixed>
     */
    protected static function buildDiabetesReport($faker, Patient $patient, array $storedReport): array
    {
        $now = now();
        $recentDays = static function (int $min, int $max) use ($faker, $now): string {
            return $now
                ->copy()
                ->subDays($faker->numberBetween($min, $max))
                ->format('d/m/Y');
        };

        $hba1cValue = round($faker->randomFloat(1, 6.2, 9.1), 1);
        $previousHba1c = max(5.8, round($hba1cValue + $faker->randomFloat(1, -0.4, 0.6), 1));
        $trend = $hba1cValue < $previousHba1c ? 'down' : ($hba1cValue > $previousHba1c ? 'up' : 'stable');

        $storedLastVisit = $patient->last_visit_at
            ? $patient->last_visit_at->format('d/m/Y')
            : null;
        $clinicalLastVisit = $storedLastVisit ?? $recentDays(30, 180);

        $storedBmi = $patient->bmi !== null
            ? round((float) $patient->bmi, 1)
            : null;
        $clinicalBmi = $storedBmi ?? round($faker->randomFloat(1, 21.5, 33.5), 1);

        $therapyProfiles = [
            [
                ['name' => 'Metformina', 'dose' => '1000 mg', 'schedule' => 'Colazione e cena'],
                ['name' => 'Insulina glargine', 'dose' => '22 U', 'schedule' => 'Ore 22:00'],
                ['name' => 'Dapagliflozin', 'dose' => '10 mg', 'schedule' => 'Mattino'],
            ],
            [
                ['name' => 'Insulina lispro', 'dose' => '6-8 U', 'schedule' => 'Prima dei pasti'],
                ['name' => 'Insulina degludec', 'dose' => '20 U', 'schedule' => 'Ore 21:00'],
            ],
            [
                ['name' => 'Metformina', 'dose' => '850 mg', 'schedule' => 'Tre volte al giorno'],
                ['name' => 'Semaglutide', 'dose' => '0.5 mg', 'schedule' => '1 volta/settimana (Lunedì)'],
            ],
        ];

        $allergySets = [
            ['Sulfonamidi'],
            ['Lattice', 'Penicillina'],
            ['Nessuna allergia nota'],
            ['Cefalosporine'],
        ];

        $selectedTherapy = $therapyProfiles[$faker->numberBetween(0, count($therapyProfiles) - 1)];
        $selectedAllergies = $allergySets[$faker->numberBetween(0, count($allergySets) - 1)];

        $report = [
            'laboratory' => [
                'hba1c' => [
                    'value' => $hba1cValue,
                    'unit' => '%',
                    'date' => $recentDays(20, 60),
                    'previous' => [
                        'value' => $previousHba1c,
                        'date' => $recentDays(80, 140),
                    ],
                    'trend' => $trend,
                ],
                'lipid_profile' => [
                    'date' => $recentDays(25, 70),
                    'total_cholesterol' => ['value' => $faker->numberBetween(150, 220), 'unit' => 'mg/dL'],
                    'ldl' => ['value' => $faker->numberBetween(70, 140), 'unit' => 'mg/dL'],
                    'hdl' => ['value' => $faker->numberBetween(38, 62), 'unit' => 'mg/dL'],
                    'triglycerides' => ['value' => $faker->numberBetween(90, 180), 'unit' => 'mg/dL'],
                ],
                'renal_function' => [
                    'date' => $recentDays(30, 80),
                    'creatinine' => ['value' => round($faker->randomFloat(2, 0.7, 1.4), 2), 'unit' => 'mg/dL'],
                    'egfr' => ['value' => $faker->numberBetween(65, 105), 'unit' => 'mL/min/1.73m²'],
                    'urea' => ['value' => $faker->numberBetween(28, 55), 'unit' => 'mg/dL'],
                ],
                'liver_function' => [
                    'date' => $recentDays(25, 90),
                    'alt' => ['value' => $faker->numberBetween(18, 45), 'unit' => 'U/L'],
                    'ast' => ['value' => $faker->numberBetween(16, 40), 'unit' => 'U/L'],
                    'gamma_gt' => ['value' => $faker->numberBetween(22, 68), 'unit' => 'U/L'],
                ],
                'uacr' => [
                    'date' => $recentDays(40, 90),
                    'value' => round($faker->randomFloat(1, 12, 45), 1),
                    'unit' => 'mg/g',
                    'category' => $faker->randomElement([
                        'Normoalbuminuria',
                        'Microalbuminuria',
                    ]),
                ],
            ],
            'screenings' => [
                'ocular' => [
                    'date' => $recentDays(120, 220),
                    'result' => $faker->randomElement([
                        'Retinopatia non proliferante lieve, controllo annuale consigliato',
                        'Nessuna retinopatia diabetica rilevata',
                        'Microaneurismi sparsi, monitoraggio semestrale',
                    ]),
                ],
                'foot_exam' => [
                    'date' => $recentDays(15, 45),
                    'result' => $faker->randomElement([
                        'Sensibilità conservata, pulsazioni pedidie presenti',
                        'Ridotta sensibilità plantare, consigliata valutazione podologica',
                        'Nessuna ulcera in atto, piedi normoidratati',
                    ]),
                ],
            ],
            'therapy' => [
                'medications' => $selectedTherapy,
                'allergies' => $selectedAllergies,
            ],
            'clinical' => [
                'last_visit' => $clinicalLastVisit,
                'last_visit_source' => $storedLastVisit ? 'recorded' : 'synthetic',
                'bmi' => $clinicalBmi,
                'bmi_source' => $storedBmi ? 'recorded' : 'synthetic',
            ],
        ];

        if (! empty($storedReport)) {
            $report = self::mergeClinicalReport($report, $storedReport);
        }

        return $report;
    }

    protected static function mergeClinicalReport(array $generated, array $stored): array
    {
        foreach ($stored as $key => $value) {
            if (is_array($value)) {
                if (self::isListArray($value)) {
                    $generated[$key] = $value;
                    continue;
                }

                $generated[$key] = self::mergeClinicalReport(
                    isset($generated[$key]) && is_array($generated[$key]) ? $generated[$key] : [],
                    $value
                );
                continue;
            }

            $generated[$key] = $value;
        }

        return $generated;
    }

    protected static function isListArray(array $array): bool
    {
        if (function_exists('array_is_list')) {
            return array_is_list($array);
        }

        $index = 0;
        foreach ($array as $key => $value) {
            if ($key !== $index) {
                return false;
            }
            $index++;
        }

        return true;
    }
}
