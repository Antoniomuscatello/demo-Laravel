<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
                    {{ __('Profilo glicemico di :name', ['name' => $patient->first_name . ' ' . $patient->last_name]) }}
                </h2>
            </div>
            <a
                href="{{ route('patients.index') }}"
                class="inline-flex items-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-600 transition hover:border-gray-400 hover:text-gray-800 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 dark:border-gray-700 dark:text-gray-300 dark:hover:border-gray-500 dark:hover:text-gray-100 dark:focus:ring-offset-gray-900"
            >
                &larr; {{ __('Torna ai pazienti') }}
            </a>
        </div>
    </x-slot>

    @php
        $timeRangeColors = [
            'very_low' => 'bg-rose-500',
            'low' => 'bg-orange-400',
            'in_range' => 'bg-emerald-500',
            'high' => 'bg-amber-400',
            'very_high' => 'bg-red-500',
        ];

        $timeRangeGradients = [
            'very_low' => 'from-rose-400 via-rose-500 to-rose-600',
            'low' => 'from-orange-300 via-orange-400 to-orange-500',
            'in_range' => 'from-emerald-400 via-emerald-500 to-emerald-600',
            'high' => 'from-amber-300 via-amber-400 to-amber-500',
            'very_high' => 'from-red-400 via-red-500 to-red-600',
        ];

        $timeRangeLabels = [
            'very_low' => __('Molto basso (<54 mg/dL)'),
            'low' => __('Basso (54-70 mg/dL)'),
            'in_range' => __('In range (70-180 mg/dL)'),
            'high' => __('Alto (180-250 mg/dL)'),
            'very_high' => __('Molto alto (>250 mg/dL)'),
        ];

        $episodeLabels = [
            'breakfast' => ['label' => __('Colazione'), 'time' => '06:00-10:00'],
            'lunch' => ['label' => __('Pranzo'), 'time' => '11:00-15:00'],
            'dinner' => ['label' => __('Cena'), 'time' => '16:00-22:00'],
            'night' => ['label' => __('Notte'), 'time' => '22:00-06:00'],
        ];

        $report = $analytics['diabetes_report'];
        $trendIcons = [
            'down' => '↓',
            'up' => '↑',
            'stable' => '→',
        ];
        $trendLabels = [
            'down' => __('In miglioramento'),
            'up' => __('In peggioramento'),
            'stable' => __('Stabile'),
        ];
        $clinical = $report['clinical'];
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto space-y-6 sm:px-6 lg:px-8">
            <div class="grid gap-6 xl:grid-cols-3">
                <div class="xl:col-span-2 grid gap-6 md:grid-cols-2">
                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Panoramica del glucosio') }}</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Valori medi delle ultime settimane') }}</p>
                            </div>
                            <span class="inline-flex items-center rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700 dark:bg-sky-900/50 dark:text-sky-200">
                                {{ __('Sensore') }}
                            </span>
                        </div>
                        <dl class="mt-6 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                            <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Media glucosio sensore') }}</dt>
                                <dd class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-100">
                                    {{ $analytics['glucose_overview']['sensor_average'] }} <span class="text-base font-normal text-gray-500 dark:text-gray-400">mg/dL</span>
                                </dd>
                                <dd class="text-xs text-gray-500 dark:text-gray-400">{{ __('± :value mg/dL', ['value' => $analytics['glucose_overview']['sensor_std_dev']]) }}</dd>
                            </div>
                            <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('GMI (Glucose Management Indicator)') }}</dt>
                                <dd class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-100">
                                    {{ $analytics['glucose_overview']['gmi'] }}%
                                </dd>
                                <dd class="text-xs text-gray-500 dark:text-gray-400">{{ __('CV: :cv%', ['cv' => $analytics['glucose_overview']['cv']]) }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Tempo in range') }}</h3>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('Distribuzione percentuale delle glicemie') }}</p>
                        <div class="mt-6 rounded-2xl bg-slate-50/70 p-4 shadow-inner ring-1 ring-slate-200/60 dark:bg-gray-900/40 dark:ring-gray-700/50">
                            <div class="relative flex h-12 items-stretch overflow-hidden rounded-full bg-white/80 ring-1 ring-white/30 backdrop-blur-sm dark:bg-gray-800/70 dark:ring-gray-700/40">
                                @foreach($analytics['time_in_range'] as $key => $value)
                                    <div
                                        class="group relative flex items-center justify-center bg-gradient-to-r {{ $timeRangeGradients[$key] ?? 'from-slate-400 to-slate-500' }} transition-all duration-500"
                                        style="width: {{ max(6, $value) }}%;"
                                        title="{{ $timeRangeLabels[$key] }} · {{ $value }}%"
                                    >
                                        @if($value >= 12)
                                            <span class="px-3 text-[11px] font-semibold uppercase tracking-wide text-white drop-shadow">{{ $value }}%</span>
                                        @endif
                                        <span class="pointer-events-none absolute inset-x-0 bottom-1 px-2 text-[10px] font-medium text-white/80 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                            {{ $timeRangeLabels[$key] }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-2 flex items-center justify-between text-[11px] uppercase tracking-wide text-slate-500 dark:text-gray-400">
                                <span>{{ __('Più episodi ipoglicemici') }}</span>
                                <span>{{ __('Range ottimale') }}</span>
                                <span>{{ __('Più episodi iperglicemici') }}</span>
                            </div>
                        </div>
                        <ul class="mt-4 space-y-2 text-xs text-gray-600 dark:text-gray-300">
                            @foreach($analytics['time_in_range'] as $key => $value)
                                <li class="flex items-center gap-2">
                                    <span class="inline-flex h-3 w-3 flex-shrink-0 rounded-full {{ $timeRangeColors[$key] ?? 'bg-gray-400' }}"></span>
                                    <span class="flex-1">{{ $timeRangeLabels[$key] }}</span>
                                    <span class="font-semibold">{{ $value }}%</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Insulina giornaliera') }}</h3>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('Dose media nelle ultime 2 settimane') }}</p>
                        <dl class="mt-6 space-y-3 text-sm">
                            <div class="flex items-baseline justify-between rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Dose totale') }}</dt>
                                <dd class="text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ $analytics['insulin']['total'] }} <span class="text-sm font-normal text-gray-500 dark:text-gray-400">U</span></dd>
                            </div>
                            <div class="flex items-baseline justify-between rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Bolo') }} ({{ $analytics['insulin']['bolus_share'] }}%)</dt>
                                <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $analytics['insulin']['bolus'] }} <span class="text-sm font-normal text-gray-500 dark:text-gray-400">U</span></dd>
                            </div>
                            <div class="flex items-baseline justify-between rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Basale') }}</dt>
                                <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $analytics['insulin']['basal'] }} <span class="text-sm font-normal text-gray-500 dark:text-gray-400">U</span></dd>
                            </div>
                            <div class="flex items-baseline justify-between rounded-lg border border-dashed border-sky-300/70 p-4 dark:border-sky-700/60">
                                <dt class="text-sky-600 dark:text-sky-300">{{ __('Correzione automatica') }}</dt>
                                <dd class="text-lg font-semibold text-sky-600 dark:text-sky-300">{{ $analytics['insulin']['auto_correction'] }} <span class="text-sm font-normal text-sky-500 dark:text-sky-400">U</span></dd>
                            </div>
                        </dl>
                    </div>

                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Uso del dispositivo') }}</h3>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('Stima delle ultime 2 settimane') }}</p>
                        <dl class="mt-6 space-y-3 text-sm">
                            <div class="flex items-baseline justify-between rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Guardian™ Sensor') }}</dt>
                                <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $analytics['device_usage']['sensor'] }}%</dd>
                            </div>
                            <div class="flex items-baseline justify-between rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('SmartGuard™ attivo') }}</dt>
                                <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $analytics['device_usage']['smartguard'] }}%</dd>
                            </div>
                            <div class="flex items-baseline justify-between rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Sostituzione set') }}</dt>
                                <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $analytics['device_usage']['change_set_days'] }} {{ __('giorni') }}</dd>
                            </div>
                            <div class="flex items-baseline justify-between rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Sostituzione serbatoio') }}</dt>
                                <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $analytics['device_usage']['change_reservoir_days'] }} {{ __('giorni') }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="flex flex-col gap-6">
                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Dati anagrafici') }}</h3>
                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Sesso') }}</dt>
                                <dd class="font-medium text-gray-900 dark:text-gray-100">{{ $patient->gender ?? '–' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Età') }}</dt>
                                <dd class="font-medium text-gray-900 dark:text-gray-100">{{ $patient->age ?? '–' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Diagnosi') }}</dt>
                                <dd class="font-medium text-gray-900 dark:text-gray-100 text-right">{{ $patient->diagnosis ?? '–' }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Impostazioni dispositivo') }}</h3>
                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Target SmartGuard™') }}</dt>
                                <dd class="font-medium text-gray-900 dark:text-gray-100">{{ $analytics['device_settings']['target'] }} <span class="text-xs text-gray-500 dark:text-gray-400">mg/dL</span></dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Insulina attiva') }}</dt>
                                <dd class="font-medium text-gray-900 dark:text-gray-100">{{ $analytics['device_settings']['active_insulin'] }} h</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Rapporto Ins/Carb') }}</dt>
                                <dd class="font-medium text-gray-900 dark:text-gray-100">{{ $analytics['device_settings']['carb_ratio'] }} g/U</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Sensibilità') }}</dt>
                                <dd class="font-medium text-gray-900 dark:text-gray-100">{{ $analytics['device_settings']['sensitivity'] }} mg/dL</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Referto clinico diabetologico') }}</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Sintesi degli esami e dei controlli recenti del paziente') }}</p>
                    </div>
                </div>

                <div class="mt-6 grid gap-6 lg:grid-cols-3">
                    <div class="space-y-4">
                        <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ __('HbA1c') }}</p>
                                    <p class="text-3xl font-semibold text-gray-900 dark:text-gray-100">{{ $report['laboratory']['hba1c']['value'] }}%</p>
                                </div>
                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ $report['laboratory']['hba1c']['date'] }}</span>
                            </div>
                            @php
                                $trendKey = $report['laboratory']['hba1c']['trend'];
                                $trendIcon = $trendIcons[$trendKey] ?? '';
                                $trendLabel = $trendLabels[$trendKey] ?? '';
                            @endphp
                            <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                                {{ __('Precedente: :value% (:date)', [
                                    'value' => $report['laboratory']['hba1c']['previous']['value'],
                                    'date' => $report['laboratory']['hba1c']['previous']['date'],
                                ]) }}
                                &middot;
                                <span class="font-medium text-gray-700 dark:text-gray-300">{{ $trendIcon }} {{ $trendLabel }}</span>
                            </p>
                        </div>

                        <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ __('Rapporto albumina/creatinina (UACR)') }}</p>
                                    <p class="text-2xl font-semibold text-gray-900 dark:text-gray-100">
                                        {{ $report['laboratory']['uacr']['value'] }} <span class="text-sm font-normal text-gray-500 dark:text-gray-400">{{ $report['laboratory']['uacr']['unit'] }}</span>
                                    </p>
                                </div>
                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ $report['laboratory']['uacr']['date'] }}</span>
                            </div>
                            <p class="mt-3 text-xs font-medium text-emerald-600 dark:text-emerald-300">{{ $report['laboratory']['uacr']['category'] }}</p>
                        </div>

                        <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                            <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ __('Valutazioni cliniche') }}</p>
                            <dl class="mt-3 space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <dt class="text-gray-500 dark:text-gray-400">{{ __('Ultima visita ambulatoriale') }}</dt>
                                    <dd class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ $clinical['last_visit'] }}
                                    </dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-gray-500 dark:text-gray-400">{{ __('BMI') }}</dt>
                                    <dd class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ number_format($clinical['bmi'], 1) }} kg/m2
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                            <div class="flex items-start justify-between">
                                <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ __('Profilo lipidico') }}</p>
                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ $report['laboratory']['lipid_profile']['date'] }}</span>
                            </div>
                            <dl class="mt-3 grid grid-cols-2 gap-3 text-sm">
                                <div>
                                    <dt class="text-gray-500 dark:text-gray-400">{{ __('Colesterolo totale') }}</dt>
                                    <dd class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ $report['laboratory']['lipid_profile']['total_cholesterol']['value'] }}
                                        {{ $report['laboratory']['lipid_profile']['total_cholesterol']['unit'] }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-gray-500 dark:text-gray-400">{{ __('LDL') }}</dt>
                                    <dd class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ $report['laboratory']['lipid_profile']['ldl']['value'] }}
                                        {{ $report['laboratory']['lipid_profile']['ldl']['unit'] }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-gray-500 dark:text-gray-400">{{ __('HDL') }}</dt>
                                    <dd class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ $report['laboratory']['lipid_profile']['hdl']['value'] }}
                                        {{ $report['laboratory']['lipid_profile']['hdl']['unit'] }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-gray-500 dark:text-gray-400">{{ __('Trigliceridi') }}</dt>
                                    <dd class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ $report['laboratory']['lipid_profile']['triglycerides']['value'] }}
                                        {{ $report['laboratory']['lipid_profile']['triglycerides']['unit'] }}
                                    </dd>
                                </div>
                            </dl>
                        </div>

                        <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                            <div class="flex items-start justify-between">
                                <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ __('Funzione renale') }}</p>
                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ $report['laboratory']['renal_function']['date'] }}</span>
                            </div>
                            <dl class="mt-3 space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <dt class="text-gray-500 dark:text-gray-400">{{ __('Creatinina') }}</dt>
                                    <dd class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ $report['laboratory']['renal_function']['creatinine']['value'] }}
                                        {{ $report['laboratory']['renal_function']['creatinine']['unit'] }}
                                    </dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-gray-500 dark:text-gray-400">{{ __('eGFR') }}</dt>
                                    <dd class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ $report['laboratory']['renal_function']['egfr']['value'] }}
                                        {{ $report['laboratory']['renal_function']['egfr']['unit'] }}
                                    </dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-gray-500 dark:text-gray-400">{{ __('Azotemia') }}</dt>
                                    <dd class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ $report['laboratory']['renal_function']['urea']['value'] }}
                                        {{ $report['laboratory']['renal_function']['urea']['unit'] }}
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                            <div class="flex items-start justify-between">
                                <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ __('Funzione epatica') }}</p>
                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ $report['laboratory']['liver_function']['date'] }}</span>
                            </div>
                            <dl class="mt-3 grid grid-cols-3 gap-3 text-sm">
                                <div>
                                    <dt class="text-gray-500 dark:text-gray-400">{{ __('ALT') }}</dt>
                                    <dd class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ $report['laboratory']['liver_function']['alt']['value'] }}
                                        {{ $report['laboratory']['liver_function']['alt']['unit'] }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-gray-500 dark:text-gray-400">{{ __('AST') }}</dt>
                                    <dd class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ $report['laboratory']['liver_function']['ast']['value'] }}
                                        {{ $report['laboratory']['liver_function']['ast']['unit'] }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-gray-500 dark:text-gray-400">{{ __('Gamma GT') }}</dt>
                                    <dd class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ $report['laboratory']['liver_function']['gamma_gt']['value'] }}
                                        {{ $report['laboratory']['liver_function']['gamma_gt']['unit'] }}
                                    </dd>
                                </div>
                            </dl>
                        </div>

                        <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                            <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ __('Screening complicanze') }}</p>
                            <dl class="mt-3 space-y-3 text-sm">
                                <div class="border-l-2 border-sky-300 pl-3">
                                    <dt class="text-gray-500 dark:text-gray-400">{{ __('Esame del fondo oculare') }}</dt>
                                    <dd class="font-medium text-gray-900 dark:text-gray-100">{{ $report['screenings']['ocular']['result'] }}</dd>
                                    <dd class="text-xs text-gray-500 dark:text-gray-400">{{ $report['screenings']['ocular']['date'] }}</dd>
                                </div>
                                <div class="border-l-2 border-amber-300 pl-3">
                                    <dt class="text-gray-500 dark:text-gray-400">{{ __('Esame del piede') }}</dt>
                                    <dd class="font-medium text-gray-900 dark:text-gray-100">{{ $report['screenings']['foot_exam']['result'] }}</dd>
                                    <dd class="text-xs text-gray-500 dark:text-gray-400">{{ $report['screenings']['foot_exam']['date'] }}</dd>
                                </div>
                            </dl>
                        </div>

                        <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                            <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ __('Terapia in corso') }}</p>
                            <ul class="mt-3 space-y-2 text-sm">
                                @foreach($report['therapy']['medications'] as $medication)
                                    <li class="flex justify-between gap-3 rounded-md bg-slate-50 px-3 py-2 text-slate-700 dark:bg-slate-900/40 dark:text-slate-200">
                                        <span class="font-medium">{{ $medication['name'] }}</span>
                                        <span class="text-right text-xs">
                                            {{ $medication['dose'] }}<br>
                                            <span class="text-[0.7rem] text-gray-500 dark:text-gray-400">{{ $medication['schedule'] }}</span>
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                            <div class="mt-4 border-t border-gray-200 pt-3 text-xs dark:border-gray-700">
                                <p class="text-gray-500 dark:text-gray-400">{{ __('Allergie note') }}</p>
                                <p class="mt-1 font-medium text-gray-900 dark:text-gray-100">
                                    {{ implode(', ', $report['therapy']['allergies']) }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Andamento glicemico giornaliero') }}</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Percentili 5-95, 25-75 e media oraria') }}</p>
                    </div>
                    <div class="flex items-center gap-3 text-xs text-gray-500 dark:text-gray-400">
                        <div class="flex items-center gap-1">
                            <span class="inline-block h-2 w-6 rounded bg-sky-200"></span> 5-95°
                        </div>
                        <div class="flex items-center gap-1">
                            <span class="inline-block h-2 w-6 rounded bg-sky-400"></span> 25-75°
                        </div>
                        <div class="flex items-center gap-1">
                            <span class="inline-block h-2 w-6 rounded bg-indigo-600"></span> {{ __('Media') }}
                        </div>
                    </div>
                </div>
                <div class="mt-6">
                    <canvas id="glucoseTrendChart" class="h-80 w-full"></canvas>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Episodi di ipoglicemia') }}</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Numero di eventi pre e post prandiali') }}</p>
                    <div class="mt-4 divide-y divide-gray-200 text-sm dark:divide-gray-700">
                        @foreach($episodeLabels as $key => $meta)
                            <div class="flex items-center justify-between py-3">
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-gray-100">{{ $meta['label'] }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $meta['time'] }}</p>
                                </div>
                                <div class="flex items-center gap-6">
                                    <div class="text-right">
                                        <p class="text-[0.7rem] text-gray-500 dark:text-gray-400">{{ __('Pre-prandiale') }}</p>
                                        <p class="text-lg font-semibold text-sky-600 dark:text-sky-300">{{ $analytics['episodes']['hypoglycemia'][$key]['pre'] }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-[0.7rem] text-gray-500 dark:text-gray-400">{{ __('Post-prandiale') }}</p>
                                        <p class="text-lg font-semibold text-indigo-600 dark:text-indigo-300">{{ $analytics['episodes']['hypoglycemia'][$key]['post'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Episodi di iperglicemia') }}</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Numero di eventi pre e post prandiali') }}</p>
                    <div class="mt-4 divide-y divide-gray-200 text-sm dark:divide-gray-700">
                        @foreach($episodeLabels as $key => $meta)
                            <div class="flex items-center justify-between py-3">
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-gray-100">{{ $meta['label'] }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $meta['time'] }}</p>
                                </div>
                                <div class="flex items-center gap-6">
                                    <div class="text-right">
                                        <p class="text-[0.7rem] text-gray-500 dark:text-gray-400">{{ __('Pre-prandiale') }}</p>
                                        <p class="text-lg font-semibold text-sky-600 dark:text-sky-300">{{ $analytics['episodes']['hyperglycemia'][$key]['pre'] }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-[0.7rem] text-gray-500 dark:text-gray-400">{{ __('Post-prandiale') }}</p>
                                        <p class="text-lg font-semibold text-indigo-600 dark:text-indigo-300">{{ $analytics['episodes']['hyperglycemia'][$key]['post'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.5/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('glucoseTrendChart');
            if (!ctx) {
                return;
            }

            const data = @json($analytics['chart']);

            const chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [
                        {
                            label: '95° percentile',
                            data: data.p95,
                            borderColor: 'rgba(59, 130, 246, 0)',
                            backgroundColor: 'rgba(125, 211, 252, 0.18)',
                            pointRadius: 0,
                            tension: 0.35,
                            fill: false,
                            order: 0,
                        },
                        {
                            label: '5° percentile',
                            data: data.p05,
                            borderColor: 'rgba(59, 130, 246, 0)',
                            backgroundColor: 'rgba(125, 211, 252, 0.18)',
                            pointRadius: 0,
                            tension: 0.35,
                            fill: { target: 0 },
                            order: 0,
                        },
                        {
                            label: '75° percentile',
                            data: data.p75,
                            borderColor: 'rgba(59, 130, 246, 0)',
                            backgroundColor: 'rgba(59, 130, 246, 0.25)',
                            pointRadius: 0,
                            tension: 0.35,
                            fill: false,
                            order: 1,
                        },
                        {
                            label: '25° percentile',
                            data: data.p25,
                            borderColor: 'rgba(59, 130, 246, 0)',
                            backgroundColor: 'rgba(59, 130, 246, 0.25)',
                            pointRadius: 0,
                            tension: 0.35,
                            fill: { target: 2 },
                            order: 1,
                        },
                        {
                            label: '{{ __('Media') }}',
                            data: data.median,
                            borderColor: 'rgba(37, 99, 235, 1)',
                            backgroundColor: 'rgba(37, 99, 235, 0.05)',
                            pointRadius: 0,
                            borderWidth: 2.4,
                            tension: 0.35,
                            fill: false,
                            order: 3,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: {
                            display: false,
                        },
                        tooltip: {
                            callbacks: {
                                label(context) {
                                    return `${context.dataset.label}: ${context.parsed.y} mg/dL`;
                                },
                            },
                        },
                    },
                    scales: {
                        y: {
                            suggestedMin: 40,
                            suggestedMax: 320,
                            title: {
                                display: true,
                                text: 'mg/dL',
                            },
                            grid: {
                                color: 'rgba(148, 163, 184, 0.2)',
                                drawBorder: false,
                            },
                        },
                        x: {
                            grid: {
                                display: false,
                            },
                        },
                    },
                },
            });
        });
    </script>
</x-app-layout>
