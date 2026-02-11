<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
                    {{ __('Report popolazione pazienti') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    {{ __('Analisi in tempo reale su composizione demografica e diagnosi registrate.') }}
                </p>
            </div>
            <div class="inline-flex items-center gap-3 rounded-full bg-sky-100 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-sky-700 dark:bg-sky-900/40 dark:text-sky-200">
                <span>{{ __('Totale pazienti') }}</span>
                <span class="text-base">{{ $totalPatients }}</span>
            </div>
        </div>
    </x-slot>

    @php
        $genderLabelsData = $genderStats->keys()->values();
        $genderValues = $genderStats->values();

        $ageLabelsData = $ageLabels->values();
        $ageValues = $ageStats->values();

        $diagnosisLabelsData = $diagnosisStats->keys()->values();
        $diagnosisValues = $diagnosisStats->values();
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto space-y-6 sm:px-6 lg:px-8">
            @if ($totalPatients === 0)
                <div class="rounded-xl border border-dashed border-gray-300 bg-white p-8 text-center text-gray-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <p class="text-lg font-semibold">{{ __('Nessun paziente registrato') }}</p>
                    <p class="mt-2 text-sm">{{ __('Aggiungi almeno un paziente per visualizzare le statistiche aggregate.') }}</p>
                    <a
                        href="{{ route('patients.create') }}"
                        class="mt-4 inline-flex items-center rounded-md bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800"
                    >
                        {{ __('Crea il primo paziente') }}
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                        <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ __('Età media') }}</h3>
                        <p class="mt-4 text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $averageAge ? $averageAge . ' anni' : '—' }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Mediana: :value anni', ['value' => $medianAge ?? '—']) }}</p>
                    </div>
                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                        <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ __('Distribuzione genere') }}</h3>
                        <ul class="mt-4 space-y-2 text-sm text-gray-700 dark:text-gray-200">
                            @foreach ($genderStats as $label => $count)
                                <li class="flex items-center justify-between">
                                    <span>{{ $label }}</span>
                                    <span class="font-semibold">{{ $count }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                        <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ __('Diagnosi prevalente') }}</h3>
                        <p class="mt-4 text-lg font-bold text-gray-900 dark:text-gray-100">{{ $topDiagnosis ?? __('Non disponibile') }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Conteggio casi: :count', ['count' => $topDiagnosis ? $diagnosisStats->first() : 0]) }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Ripartizione per genere') }}</h3>
                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ __('Percentuale sul totale') }}</span>
                        </div>
                        <div class="mt-6 h-72">
                            <canvas id="genderChart"></canvas>
                        </div>
                    </div>

                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Distribuzione fasce d\'età') }}</h3>
                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ __('Classi predefinite in anni') }}</span>
                        </div>
                        <div class="mt-6 h-72">
                            <canvas id="ageChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Diagnosi registrate') }}</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Focus sulle principali condizioni diabetologiche assegnate ai pazienti.') }}</p>
                        </div>
                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ __('Prime voci ordinate per frequenza') }}</span>
                    </div>
                    <div class="mt-6 h-80">
                        <canvas id="diagnosisChart"></canvas>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @if ($totalPatients > 0)
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.5/dist/chart.umd.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const baseColor = (() => {
                    const value = getComputedStyle(document.documentElement).getPropertyValue('--tw-prose-body') || '';
                    return value.trim() || '#111827';
                })();

                const genderCtx = document.getElementById('genderChart');
                if (genderCtx) {
                    new Chart(genderCtx, {
                        type: 'doughnut',
                        data: {
                            labels: @json($genderLabelsData),
                            datasets: [{
                                data: @json($genderValues),
                                backgroundColor: ['#0ea5e9', '#6366f1', '#f97316', '#94a3b8'],
                                borderWidth: 0,
                            }],
                        },
                        options: {
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        color: baseColor,
                                    },
                                },
                            },
                        },
                    });
                }

                const ageCtx = document.getElementById('ageChart');
                if (ageCtx) {
                    new Chart(ageCtx, {
                        type: 'bar',
                        data: {
                            labels: @json($ageLabelsData),
                            datasets: [{
                                label: @json(__('Pazienti')),
                                data: @json($ageValues),
                                backgroundColor: '#14b8a6',
                                borderRadius: 6,
                            }],
                        },
                        options: {
                            scales: {
                                x: {
                                    ticks: { color: baseColor },
                                },
                                y: {
                                    ticks: { color: baseColor, precision:0 },
                                    beginAtZero: true,
                                },
                            },
                            plugins: {
                                legend: { display: false },
                            },
                        },
                    });
                }

                const diagnosisCtx = document.getElementById('diagnosisChart');
                if (diagnosisCtx) {
                    new Chart(diagnosisCtx, {
                        type: 'bar',
                        data: {
                            labels: @json($diagnosisLabelsData),
                            datasets: [{
                                label: @json(__('Numero pazienti')),
                                data: @json($diagnosisValues),
                                backgroundColor: '#8b5cf6',
                                borderRadius: 6,
                            }],
                        },
                        options: {
                            indexAxis: 'y',
                            scales: {
                                x: {
                                    ticks: { color: baseColor, precision:0 },
                                    beginAtZero: true,
                                },
                                y: {
                                    ticks: { color: baseColor },
                                },
                            },
                            plugins: {
                                legend: { display: false },
                            },
                        },
                    });
                }
            });
        </script>
    @endif
</x-app-layout>
