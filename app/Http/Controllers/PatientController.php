<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Support\PatientGlucoseInsights;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PatientController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $patientsQuery = Patient::select([
                'id',
                'first_name',
                'last_name',
                'gender',
                'age',
                'fiscal_code',
                'diagnosis',
            ])
            ->orderBy('last_name')
            ->orderBy('first_name');

        if ($search !== '') {
            $patientsQuery->where(function ($query) use ($search) {
                $query->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('gender', 'like', "%{$search}%")
                    ->orWhere('fiscal_code', 'like', "%{$search}%")
                    ->orWhere('diagnosis', 'like', "%{$search}%");
            });
        }

        $genderFilter = $request->query('gender');

        if ($genderFilter === 'M' || $genderFilter === 'F') {
            $patientsQuery->where('gender', $genderFilter);
        }

        $patients = $patientsQuery->limit(50)->get();

        return view('patients.index', [
            'patients' => $patients,
            'search' => $search,
            'genderFilter' => $genderFilter,
        ]);
    }

    public function show(Patient $patient): View
    {
        $analytics = PatientGlucoseInsights::make($patient);

        return view('patients.show', [
            'patient'    => $patient,
            'analytics'  => $analytics,
        ]);
    }

    public function create(): View
    {
        return view('patients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $mode = $request->input('mode', 'manual');

        if ($mode === 'import') {
            return $this->importPatients($request);
        }

        $validated = $request->validate([
            'first_name'                => ['required', 'string', 'max:80'],
            'last_name'                 => ['required', 'string', 'max:120'],
            'gender'                    => ['nullable', 'in:M,F,Altro'],
            'age'                       => ['required', 'integer', 'between:0,120'],
            'birth_date'                => ['nullable', 'date'],
            'fiscal_code'               => ['required', 'string', 'size:16', 'unique:patients,fiscal_code'],
            'diagnosis'                 => ['required', 'string', 'max:255'],
            'last_visit_at'             => ['nullable', 'date'],
            'email'                     => ['nullable', 'email', 'max:255', 'unique:patients,email'],
            'bmi'                       => ['nullable', 'numeric', 'between:10,80'],
            'hba1c'                     => ['nullable', 'numeric', 'between:3,18'],
            'fasting_glucose'           => ['nullable', 'integer', 'between:40,600'],
            'sbp'                       => ['nullable', 'integer', 'between:70,240'],
            'dbp'                       => ['nullable', 'integer', 'between:40,140'],
            'cholesterol'               => ['nullable', 'integer', 'between:70,400'],
            'therapy'                   => ['nullable', 'string', 'max:255'],
            'notes'                     => ['nullable', 'string', 'max:1000'],
            // Referto clinico
            'hba1c_date'                => ['nullable', 'date'],
            'hba1c_previous_value'      => ['nullable', 'numeric', 'between:3,18'],
            'hba1c_previous_date'       => ['nullable', 'date'],
            'uacr_value'                => ['nullable', 'numeric', 'between:0,500'],
            'uacr_date'                 => ['nullable', 'date'],
            'uacr_category'             => ['nullable', 'string', 'max:80'],
            'lipid_date'                => ['nullable', 'date'],
            'lipid_total'               => ['nullable', 'integer', 'between:70,400'],
            'lipid_ldl'                 => ['nullable', 'integer', 'between:40,250'],
            'lipid_hdl'                 => ['nullable', 'integer', 'between:20,140'],
            'lipid_triglycerides'       => ['nullable', 'integer', 'between:40,600'],
            'renal_date'                => ['nullable', 'date'],
            'renal_creatinine'          => ['nullable', 'numeric', 'between:0,10'],
            'renal_egfr'                => ['nullable', 'numeric', 'between:5,150'],
            'renal_urea'                => ['nullable', 'integer', 'between:5,200'],
            'liver_date'                => ['nullable', 'date'],
            'liver_alt'                 => ['nullable', 'integer', 'between:0,400'],
            'liver_ast'                 => ['nullable', 'integer', 'between:0,400'],
            'liver_gamma_gt'            => ['nullable', 'integer', 'between:0,600'],
            'screening_ocular_result'   => ['nullable', 'string', 'max:255'],
            'screening_ocular_date'     => ['nullable', 'date'],
            'screening_foot_result'     => ['nullable', 'string', 'max:255'],
            'screening_foot_date'       => ['nullable', 'date'],
            'therapy_medications'       => ['nullable', 'array'],
            'therapy_medications.*.name'     => ['nullable', 'string', 'max:120'],
            'therapy_medications.*.dose'     => ['nullable', 'string', 'max:120'],
            'therapy_medications.*.schedule' => ['nullable', 'string', 'max:160'],
            'therapy_allergies'         => ['nullable', 'string', 'max:255'],
        ]);

        $attributes = $this->buildPatientAttributes($validated + [
            'smoker' => $request->boolean('smoker'),
        ]);

        Patient::create($attributes);

        return redirect()
            ->route('patients.index')
            ->with('status', 'Paziente aggiunto correttamente.');
    }

    protected function importPatients(Request $request): RedirectResponse
    {
        $request->validate([
            'patient_file' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        $file = $request->file('patient_file');
        $lines = file($file->getRealPath(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if (empty($lines)) {
            return back()
                ->withErrors(['patient_file' => 'Il file caricato è vuoto.'])
                ->withInput(['mode' => 'import']);
        }

        $delimiter = ',';
        if (isset($lines[0]) && str_contains($lines[0], ';') && !str_contains($lines[0], ',')) {
            $delimiter = ';';
        }

        $headers = null;
        $rows = [];
        $errors = [];
        $fiscalCodes = [];

        foreach ($lines as $index => $line) {
            $columns = str_getcsv($line, $delimiter);

            if ($headers === null) {
                $headers = array_map(static fn ($header) => strtolower(trim($header)), $columns);
                continue;
            }

            if ($columns === [null] || count(array_filter($columns, static fn ($value) => trim((string) $value) !== '')) === 0) {
                continue;
            }

            if (count($columns) !== count($headers)) {
                $errors[] = "Riga " . ($index + 1) . ": numero di colonne non valido.";
                continue;
            }

            $row = array_map(static fn ($value) => trim((string) $value), $columns);
            $payload = array_combine($headers, $row);
            $payload = $this->prepareImportPayload($payload);

            $validator = Validator::make($payload, [
                'first_name'                => ['required', 'string', 'max:80'],
                'last_name'                 => ['required', 'string', 'max:120'],
                'gender'                    => ['nullable', 'in:M,F,Altro'],
                'age'                       => ['required', 'integer', 'between:0,120'],
                'birth_date'                => ['nullable', 'date_format:Y-m-d'],
                'fiscal_code'               => ['required', 'string', 'size:16', 'unique:patients,fiscal_code'],
                'diagnosis'                 => ['required', 'string', 'max:255'],
                'last_visit_at'             => ['nullable', 'date_format:Y-m-d'],
                'email'                     => ['nullable', 'email', 'max:255', 'unique:patients,email'],
                'bmi'                       => ['nullable', 'numeric', 'between:10,80'],
                'hba1c'                     => ['nullable', 'numeric', 'between:3,18'],
                'fasting_glucose'           => ['nullable', 'integer', 'between:40,600'],
                'sbp'                       => ['nullable', 'integer', 'between:70,240'],
                'dbp'                       => ['nullable', 'integer', 'between:40,140'],
                'cholesterol'               => ['nullable', 'integer', 'between:70,400'],
                'therapy'                   => ['nullable', 'string', 'max:255'],
                'notes'                     => ['nullable', 'string', 'max:1000'],
                'smoker'                    => ['nullable'],
                'hba1c_date'                => ['nullable', 'date_format:Y-m-d'],
                'hba1c_previous_value'      => ['nullable', 'numeric', 'between:3,18'],
                'hba1c_previous_date'       => ['nullable', 'date_format:Y-m-d'],
                'uacr_value'                => ['nullable', 'numeric', 'between:0,500'],
                'uacr_date'                 => ['nullable', 'date_format:Y-m-d'],
                'uacr_category'             => ['nullable', 'string', 'max:80'],
                'lipid_date'                => ['nullable', 'date_format:Y-m-d'],
                'lipid_total'               => ['nullable', 'integer', 'between:70,400'],
                'lipid_ldl'                 => ['nullable', 'integer', 'between:40,250'],
                'lipid_hdl'                 => ['nullable', 'integer', 'between:20,140'],
                'lipid_triglycerides'       => ['nullable', 'integer', 'between:40,600'],
                'renal_date'                => ['nullable', 'date_format:Y-m-d'],
                'renal_creatinine'          => ['nullable', 'numeric', 'between:0,10'],
                'renal_egfr'                => ['nullable', 'numeric', 'between:5,150'],
                'renal_urea'                => ['nullable', 'integer', 'between:5,200'],
                'liver_date'                => ['nullable', 'date_format:Y-m-d'],
                'liver_alt'                 => ['nullable', 'integer', 'between:0,400'],
                'liver_ast'                 => ['nullable', 'integer', 'between:0,400'],
                'liver_gamma_gt'            => ['nullable', 'integer', 'between:0,600'],
                'screening_ocular_result'   => ['nullable', 'string', 'max:255'],
                'screening_ocular_date'     => ['nullable', 'date_format:Y-m-d'],
                'screening_foot_result'     => ['nullable', 'string', 'max:255'],
                'screening_foot_date'       => ['nullable', 'date_format:Y-m-d'],
                'therapy_medications'       => ['nullable', 'array'],
                'therapy_medications.*.name'     => ['nullable', 'string', 'max:120'],
                'therapy_medications.*.dose'     => ['nullable', 'string', 'max:120'],
                'therapy_medications.*.schedule' => ['nullable', 'string', 'max:160'],
                'therapy_allergies'         => ['nullable', 'string', 'max:255'],
            ]);

            if ($validator->fails()) {
                $messages = implode('; ', $validator->errors()->all());
                $errors[] = "Riga " . ($index + 1) . ": " . $messages;
                continue;
            }

            $fiscal = Str::upper($payload['fiscal_code']);

            if (in_array($fiscal, $fiscalCodes, true)) {
                $errors[] = "Riga " . ($index + 1) . ": codice fiscale duplicato all'interno del file ({$fiscal}).";
                continue;
            }

            $payload['fiscal_code'] = $fiscal;
            $fiscalCodes[] = $fiscal;
            $rows[] = $payload;
        }

        if (! empty($errors)) {
            return back()
                ->withErrors(['patient_file' => implode("\n", $errors)])
                ->withInput(['mode' => 'import']);
        }

        DB::transaction(function () use ($rows) {
            foreach ($rows as $payload) {
                Patient::create($this->buildPatientAttributes($payload));
            }
        });

        return redirect()
            ->route('patients.index')
            ->with('status', sprintf('%d pazienti importati correttamente.', count($rows)));
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    protected function buildPatientAttributes(array $payload): array
    {
        return [
            'first_name'      => $payload['first_name'],
            'last_name'       => $payload['last_name'],
            'gender'          => $payload['gender'] ?? null,
            'age'             => isset($payload['age']) ? (int) $payload['age'] : null,
            'birth_date'      => $this->normalizeDate($payload['birth_date'] ?? null),
            'fiscal_code'     => Str::upper($payload['fiscal_code']),
            'diagnosis'       => $payload['diagnosis'],
            'last_visit_at'   => $this->normalizeDate($payload['last_visit_at'] ?? null),
            'email'           => $payload['email'] ?? null,
            'bmi'             => $this->normalizeFloat($payload['bmi'] ?? null),
            'hba1c'           => $this->normalizeFloat($payload['hba1c'] ?? null),
            'fasting_glucose' => $this->normalizeInt($payload['fasting_glucose'] ?? null),
            'sbp'             => $this->normalizeInt($payload['sbp'] ?? null),
            'dbp'             => $this->normalizeInt($payload['dbp'] ?? null),
            'cholesterol'     => $this->normalizeInt($payload['cholesterol'] ?? null),
            'therapy'         => $payload['therapy'] ?? null,
            'notes'           => $payload['notes'] ?? null,
            'smoker'          => isset($payload['smoker'])
                ? (bool) filter_var($payload['smoker'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
                : false,
            'clinical_report' => $this->buildClinicalReportFromPayload($payload),
        ];
    }

    protected function normalizeDate(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable $exception) {
            return null;
        }
    }

    protected function normalizeFloat($value): ?float
    {
        return $this->normalizeDecimal($value, 1);
    }

    protected function normalizeInt($value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        $normalized = str_replace(',', '.', (string) $value);

        if (! is_numeric($normalized)) {
            return null;
        }

        return (int) round((float) $normalized);
    }

    protected function normalizeDecimal($value, int $precision = 1): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        $normalized = str_replace(',', '.', (string) $value);

        if (! is_numeric($normalized)) {
            return null;
        }

        return round((float) $normalized, $precision);
    }

    protected function formatClinicalDate(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            return Carbon::parse($value)->format('d/m/Y');
        } catch (\Throwable $exception) {
            return null;
        }
    }

    protected function normalizeNumericString($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return str_replace(',', '.', (string) $value);
    }

    /**
     * @param array<string, mixed> $payload
     */
    protected function buildClinicalReportFromPayload(array $payload): ?array
    {
        $report = [];

        $currentHba1c = $this->normalizeFloat($payload['hba1c'] ?? null);
        $hba1cDate = $this->normalizeDate($payload['hba1c_date'] ?? null);
        $previousHba1c = $this->normalizeFloat($payload['hba1c_previous_value'] ?? null);
        $previousDate = $this->normalizeDate($payload['hba1c_previous_date'] ?? null);

        if ($currentHba1c !== null || $hba1cDate || $previousHba1c !== null || $previousDate) {
            $trend = null;
            if ($currentHba1c !== null && $previousHba1c !== null) {
                $trend = $currentHba1c < $previousHba1c ? 'down' : ($currentHba1c > $previousHba1c ? 'up' : 'stable');
            }

            $entry = [
                'value' => $currentHba1c,
                'unit'  => '%',
                'date'  => $this->formatClinicalDate($hba1cDate),
            ];

            if ($previousHba1c !== null || $previousDate) {
                $entry['previous'] = $this->cleanRecursive([
                    'value' => $previousHba1c,
                    'date'  => $this->formatClinicalDate($previousDate),
                ]);
            }

            if ($trend !== null) {
                $entry['trend'] = $trend;
            }

            $report['laboratory']['hba1c'] = $this->cleanRecursive($entry);
        }

        $uacrValue = $this->normalizeDecimal($payload['uacr_value'] ?? null, 1);
        $uacrDate = $this->normalizeDate($payload['uacr_date'] ?? null);
        $uacrCategory = $payload['uacr_category'] ?? null;

        if ($uacrValue !== null || $uacrDate || $uacrCategory) {
            $report['laboratory']['uacr'] = $this->cleanRecursive([
                'value'    => $uacrValue,
                'unit'     => 'mg/g',
                'date'     => $this->formatClinicalDate($uacrDate),
                'category' => $uacrCategory,
            ]);
        }

        $lipidProfile = $this->cleanRecursive([
            'date' => $this->formatClinicalDate($this->normalizeDate($payload['lipid_date'] ?? null)),
            'total_cholesterol' => $this->labMeasurement($payload['lipid_total'] ?? null, 'mg/dL'),
            'ldl'               => $this->labMeasurement($payload['lipid_ldl'] ?? null, 'mg/dL'),
            'hdl'               => $this->labMeasurement($payload['lipid_hdl'] ?? null, 'mg/dL'),
            'triglycerides'     => $this->labMeasurement($payload['lipid_triglycerides'] ?? null, 'mg/dL'),
        ]);

        if (! empty($lipidProfile)) {
            $report['laboratory']['lipid_profile'] = $lipidProfile;
        }

        $renalFunction = $this->cleanRecursive([
            'date'       => $this->formatClinicalDate($this->normalizeDate($payload['renal_date'] ?? null)),
            'creatinine' => $this->labMeasurement($payload['renal_creatinine'] ?? null, 'mg/dL', 2),
            'egfr'       => $this->labMeasurement($payload['renal_egfr'] ?? null, 'mL/min/1.73m²'),
            'urea'       => $this->labMeasurement($payload['renal_urea'] ?? null, 'mg/dL'),
        ]);

        if (! empty($renalFunction)) {
            $report['laboratory']['renal_function'] = $renalFunction;
        }

        $liverFunction = $this->cleanRecursive([
            'date'     => $this->formatClinicalDate($this->normalizeDate($payload['liver_date'] ?? null)),
            'alt'      => $this->labMeasurement($payload['liver_alt'] ?? null, 'U/L'),
            'ast'      => $this->labMeasurement($payload['liver_ast'] ?? null, 'U/L'),
            'gamma_gt' => $this->labMeasurement($payload['liver_gamma_gt'] ?? null, 'U/L'),
        ]);

        if (! empty($liverFunction)) {
            $report['laboratory']['liver_function'] = $liverFunction;
        }

        $ocularScreening = $this->cleanRecursive([
            'date'   => $this->formatClinicalDate($this->normalizeDate($payload['screening_ocular_date'] ?? null)),
            'result' => $payload['screening_ocular_result'] ?? null,
        ]);

        if (! empty($ocularScreening)) {
            $report['screenings']['ocular'] = $ocularScreening;
        }

        $footScreening = $this->cleanRecursive([
            'date'   => $this->formatClinicalDate($this->normalizeDate($payload['screening_foot_date'] ?? null)),
            'result' => $payload['screening_foot_result'] ?? null,
        ]);

        if (! empty($footScreening)) {
            $report['screenings']['foot_exam'] = $footScreening;
        }

        $medications = $this->sanitizeMedications($payload['therapy_medications'] ?? []);
        $allergies = $this->normalizeAllergies($payload['therapy_allergies'] ?? null);

        if (! empty($medications) || ! empty($allergies)) {
            $report['therapy'] = [
                'medications' => $medications,
                'allergies'   => $allergies,
            ];
        }

        $clinical = $this->cleanRecursive([
            'last_visit'       => $this->formatClinicalDate($this->normalizeDate($payload['last_visit_at'] ?? null)),
            'last_visit_source'=> isset($payload['last_visit_at']) && $payload['last_visit_at'] !== null ? 'recorded' : null,
            'bmi'              => $this->normalizeFloat($payload['bmi'] ?? null),
            'bmi_source'       => isset($payload['bmi']) && $payload['bmi'] !== null ? 'recorded' : null,
        ]);

        if (! empty($clinical)) {
            $report['clinical'] = $clinical;
        }

        $report = $this->cleanRecursive($report);

        return empty($report) ? null : $report;
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    protected function prepareImportPayload(array $payload): array
    {
        foreach ([
            'bmi',
            'hba1c',
            'hba1c_previous_value',
            'uacr_value',
            'lipid_total',
            'lipid_ldl',
            'lipid_hdl',
            'lipid_triglycerides',
            'renal_creatinine',
            'renal_egfr',
            'renal_urea',
            'liver_alt',
            'liver_ast',
            'liver_gamma_gt',
            'fasting_glucose',
            'sbp',
            'dbp',
            'cholesterol',
        ] as $numericField) {
            if (array_key_exists($numericField, $payload)) {
                $payload[$numericField] = $this->normalizeNumericString($payload[$numericField]);
            }
        }

        if (isset($payload['therapy_medications'])) {
            $payload['therapy_medications'] = $this->parseMedicationsString($payload['therapy_medications']);
        }

        if (isset($payload['gender'])) {
            $payload['gender'] = strtoupper((string) $payload['gender']);
        }

        if (isset($payload['diagnosis'])) {
            $payload['diagnosis'] = trim((string) $payload['diagnosis']);
        }

        if (isset($payload['therapy_allergies'])) {
            $payload['therapy_allergies'] = trim((string) $payload['therapy_allergies']);
        }

        return $payload;
    }

    /**
     * @param array<int, array<string, string|null>>|mixed $medications
     * @return array<int, array<string, string>>
     */
    protected function sanitizeMedications($medications): array
    {
        if (! is_array($medications)) {
            return [];
        }

        $clean = [];

        foreach ($medications as $entry) {
            if (! is_array($entry)) {
                continue;
            }

            $name = trim((string) ($entry['name'] ?? ''));
            $dose = trim((string) ($entry['dose'] ?? ''));
            $schedule = trim((string) ($entry['schedule'] ?? ''));

            if ($name === '' && $dose === '' && $schedule === '') {
                continue;
            }

            $clean[] = $this->cleanRecursive([
                'name'     => $name,
                'dose'     => $dose,
                'schedule' => $schedule,
            ]);
        }

        return $clean;
    }

    protected function normalizeAllergies($value): array
    {
        if ($value === null || $value === '') {
            return [];
        }

        if (is_array($value)) {
            return array_values(array_filter(array_map('trim', $value), static fn ($item) => $item !== ''));
        }

        $parts = preg_split('/[;,\\n]+/', (string) $value) ?: [];

        return array_values(array_filter(array_map('trim', $parts), static fn ($item) => $item !== ''));
    }

    protected function parseMedicationsString(?string $value): array
    {
        if ($value === null || trim($value) === '') {
            return [];
        }

        $rows = preg_split('/[\\r\\n]+|;/', $value) ?: [];
        $medications = [];

        foreach ($rows as $row) {
            $row = trim($row);
            if ($row === '') {
                continue;
            }

            $parts = array_map('trim', explode('|', $row));
            $medications[] = [
                'name'     => $parts[0] ?? '',
                'dose'     => $parts[1] ?? '',
                'schedule' => $parts[2] ?? '',
            ];
        }

        return $medications;
    }

    protected function labMeasurement($value, string $unit, int $precision = 0): ?array
    {
        $normalized = $precision > 0
            ? $this->normalizeDecimal($value, $precision)
            : $this->normalizeInt($value);

        if ($normalized === null) {
            return null;
        }

        return [
            'value' => $normalized,
            'unit'  => $unit,
        ];
    }

    protected function cleanRecursive(array $data): array
    {
        $clean = [];

        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $nested = $this->cleanRecursive($value);
                if (! empty($nested)) {
                    $clean[$key] = $nested;
                }
            } elseif ($value !== null && $value !== '') {
                $clean[$key] = $value;
            }
        }

        return $clean;
    }
}
