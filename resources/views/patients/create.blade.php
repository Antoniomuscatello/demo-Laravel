<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Aggiungi paziente') }}
        </h2>
    </x-slot>

    @php
        $mode = old('mode', 'manual');
        $medications = old('therapy_medications', []);
        if (! is_array($medications)) {
            $medications = [];
        }
        $medications = array_values($medications);
        $medications = array_pad($medications, 3, ['name' => '', 'dose' => '', 'schedule' => '']);
    @endphp

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                <div class="space-y-8 px-6 py-6 text-gray-900 dark:text-gray-100">
                    @if ($errors->any())
                        <div class="rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 dark:border-rose-900/50 dark:bg-rose-900/30 dark:text-rose-200">
                            <ul class="space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="space-y-1">
                            <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                                {{ __('Scegli come inserire i dati del paziente') }}
                            </h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ __('Passa rapidamente tra inserimento manuale guidato e importazione da file CSV o TXT.') }}
                            </p>
                        </div>
                        <div class="inline-flex rounded-full bg-gray-100 p-1 shadow-inner dark:bg-gray-800/70">
                            <button
                                type="button"
                                data-patient-mode="manual"
                                class="mode-toggle inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold text-gray-600 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 dark:text-gray-300"
                            >
                                {{ __('Compilazione manuale') }}
                            </button>
                            <button
                                type="button"
                                data-patient-mode="import"
                                class="mode-toggle inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold text-gray-600 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 dark:text-gray-300"
                            >
                                {{ __('Importa da file') }}
                            </button>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('patients.store') }}" enctype="multipart/form-data" class="space-y-8">
                        @csrf
                        <input type="hidden" name="mode" id="patient-form-mode" value="{{ $mode }}">

                        <div id="manual-section" class="{{ $mode === 'import' ? 'hidden' : '' }}">
                            <div class="space-y-6">
                                <div class="grid gap-6 lg:grid-cols-[16rem_1fr] xl:grid-cols-[18rem_1fr]">
                                    <aside class="hidden lg:block">
                                        <div class="sticky top-28 space-y-4 rounded-2xl border border-gray-200 bg-white/70 p-4 shadow-sm backdrop-blur dark:border-gray-700 dark:bg-gray-800/70">
                                            <div>
                                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                                    {{ __('Sezioni rapide') }}
                                                </p>
                                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                    {{ __('Clicca per passare immediatamente alla sezione desiderata.') }}
                                                </p>
                                            </div>
                                            <nav class="space-y-1" aria-label="{{ __('Navigazione sezioni paziente') }}">
                                                <button type="button" data-section-link="manual-anagrafica" class="section-link flex w-full items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold text-gray-600 transition hover:bg-sky-50 hover:text-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 dark:text-gray-300 dark:hover:bg-gray-700/70">
                                                    <span class="section-index flex h-7 w-7 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-600 dark:bg-gray-700 dark:text-gray-300">1</span>
                                                    <span>{{ __('Anagrafica') }}</span>
                                                </button>
                                                <button type="button" data-section-link="manual-parametri" class="section-link flex w-full items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold text-gray-600 transition hover:bg-sky-50 hover:text-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 dark:text-gray-300 dark:hover:bg-gray-700/70">
                                                    <span class="section-index flex h-7 w-7 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-600 dark:bg-gray-700 dark:text-gray-300">2</span>
                                                    <span>{{ __('Parametri') }}</span>
                                                </button>
                                                <button type="button" data-section-link="manual-referto" class="section-link flex w-full items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold text-gray-600 transition hover:bg-sky-50 hover:text-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 dark:text-gray-300 dark:hover:bg-gray-700/70">
                                                    <span class="section-index flex h-7 w-7 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-600 dark:bg-gray-700 dark:text-gray-300">3</span>
                                                    <span>{{ __('Referto clinico') }}</span>
                                                </button>
                                                <button type="button" data-section-link="manual-screening" class="section-link flex w-full items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold text-gray-600 transition hover:bg-sky-50 hover:text-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 dark:text-gray-300 dark:hover:bg-gray-700/70">
                                                    <span class="section-index flex h-7 w-7 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-600 dark:bg-gray-700 dark:text-gray-300">4</span>
                                                    <span>{{ __('Screening') }}</span>
                                                </button>
                                                <button type="button" data-section-link="manual-terapie" class="section-link flex w-full items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold text-gray-600 transition hover:bg-sky-50 hover:text-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 dark:text-gray-300 dark:hover:bg-gray-700/70">
                                                    <span class="section-index flex h-7 w-7 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-600 dark:bg-gray-700 dark:text-gray-300">5</span>
                                                    <span>{{ __('Terapie') }}</span>
                                                </button>
                                                <button type="button" data-section-link="manual-note" class="section-link flex w-full items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold text-gray-600 transition hover:bg-sky-50 hover:text-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 dark:text-gray-300 dark:hover:bg-gray-700/70">
                                                    <span class="section-index flex h-7 w-7 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-600 dark:bg-gray-700 dark:text-gray-300">6</span>
                                                    <span>{{ __('Note') }}</span>
                                                </button>
                                            </nav>
                                        </div>
                                    </aside>

                                    <div class="space-y-6">
                                        <div class="lg:hidden">
                                            <div class="flex gap-2 overflow-x-auto rounded-full border border-gray-200 bg-white p-2 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                                                <button type="button" data-section-link="manual-anagrafica" class="section-chip whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold text-gray-600 transition hover:bg-sky-50 hover:text-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 dark:text-gray-300 dark:hover:bg-gray-700/70">
                                                    {{ __('Anagrafica') }}
                                                </button>
                                                <button type="button" data-section-link="manual-parametri" class="section-chip whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold text-gray-600 transition hover:bg-sky-50 hover:text-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 dark:text-gray-300 dark:hover:bg-gray-700/70">
                                                    {{ __('Parametri') }}
                                                </button>
                                                <button type="button" data-section-link="manual-referto" class="section-chip whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold text-gray-600 transition hover:bg-sky-50 hover:text-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 dark:text-gray-300 dark:hover:bg-gray-700/70">
                                                    {{ __('Referto') }}
                                                </button>
                                                <button type="button" data-section-link="manual-screening" class="section-chip whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold text-gray-600 transition hover:bg-sky-50 hover:text-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 dark:text-gray-300 dark:hover:bg-gray-700/70">
                                                    {{ __('Screening') }}
                                                </button>
                                                <button type="button" data-section-link="manual-terapie" class="section-chip whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold text-gray-600 transition hover:bg-sky-50 hover:text-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 dark:text-gray-300 dark:hover:bg-gray-700/70">
                                                    {{ __('Terapie') }}
                                                </button>
                                                <button type="button" data-section-link="manual-note" class="section-chip whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold text-gray-600 transition hover:bg-sky-50 hover:text-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 dark:text-gray-300 dark:hover:bg-gray-700/70">
                                                    {{ __('Note') }}
                                                </button>
                                            </div>
                                        </div>

                                        <section id="manual-anagrafica" data-section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                                            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-gray-100 pb-4 dark:border-gray-700/60">
                                                <div>
                                                    <p class="text-xs font-semibold uppercase tracking-wide text-sky-600 dark:text-sky-400">{{ __('Sezione 1') }}</p>
                                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                                        {{ __('Anagrafica e contatti') }}
                                                    </h3>
                                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                                        {{ __('Identifica rapidamente il paziente e aggiungi i riferimenti principali.') }}
                                                    </p>
                                                </div>
                                                <span class="inline-flex items-center rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-700 dark:bg-sky-900/40 dark:text-sky-200">
                                                    {{ __('Richiesto') }}
                                                </span>
                                            </div>
                                            <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                                                <div>
                                                    <label for="first_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ __('Nome') }}
                                                    </label>
                                                    <input
                                                        type="text"
                                                        id="first_name"
                                                        name="first_name"
                                                        value="{{ old('first_name') }}"
                                                        maxlength="80"
                                                        required
                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >
                                                </div>
                                                <div>
                                                    <label for="last_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ __('Cognome') }}
                                                    </label>
                                                    <input
                                                        type="text"
                                                        id="last_name"
                                                        name="last_name"
                                                        value="{{ old('last_name') }}"
                                                        maxlength="120"
                                                        required
                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >
                                                </div>
                                                <div>
                                                    <label for="gender" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ __('Sesso') }}
                                                    </label>
                                                    <select
                                                        id="gender"
                                                        name="gender"
                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >
                                                        <option value="">{{ __('Seleziona') }}</option>
                                                        <option value="F" @selected(old('gender') === 'F')>F</option>
                                                        <option value="M" @selected(old('gender') === 'M')>M</option>
                                                        <option value="Altro" @selected(old('gender') === 'Altro')>{{ __('Altro') }}</option>
                                                    </select>
                                                </div>
                                                <div>
                                                    <label for="age" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ __('Età') }}
                                                    </label>
                                                    <input
                                                        type="number"
                                                        id="age"
                                                        name="age"
                                                        value="{{ old('age') }}"
                                                        min="0"
                                                        max="120"
                                                        required
                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >
                                                </div>
                                                <div>
                                                    <label for="birth_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ __('Data di nascita') }}
                                                    </label>
                                                    <input
                                                        type="date"
                                                        id="birth_date"
                                                        name="birth_date"
                                                        value="{{ old('birth_date') }}"
                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >
                                                </div>
                                                <div>
                                                    <label for="fiscal_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ __('Codice fiscale') }}
                                                    </label>
                                                    <input
                                                        type="text"
                                                        id="fiscal_code"
                                                        name="fiscal_code"
                                                        value="{{ old('fiscal_code') }}"
                                                        maxlength="16"
                                                        required
                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 uppercase shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >
                                                </div>
                                                <div>
                                                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ __('Email (opzionale)') }}
                                                    </label>
                                                    <input
                                                        type="email"
                                                        id="email"
                                                        name="email"
                                                        value="{{ old('email') }}"
                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >
                                                </div>
                                                <div class="md:col-span-2">
                                                    <label for="diagnosis" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ __('Diagnosi principale') }}
                                                    </label>
                                                    <input
                                                        type="text"
                                                        id="diagnosis"
                                                        name="diagnosis"
                                                        value="{{ old('diagnosis') }}"
                                                        maxlength="255"
                                                        required
                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >
                                                </div>
                                                <div>
                                                    <label for="last_visit_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ __('Ultima visita ambulatoriale') }}
                                                    </label>
                                                    <input
                                                        type="date"
                                                        id="last_visit_at"
                                                        name="last_visit_at"
                                                        value="{{ old('last_visit_at') }}"
                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >
                                                </div>
                                                <div class="md:col-span-2">
                                                    <label class="inline-flex w-full items-center gap-3 rounded-md border border-gray-200/70 bg-gray-50 px-4 py-3 text-sm font-medium text-gray-700 dark:border-gray-700/60 dark:bg-gray-900/40 dark:text-gray-300">
                                                        <input
                                                            type="checkbox"
                                                            name="smoker"
                                                            value="1"
                                                            @checked(old('smoker'))
                                                            class="rounded border-gray-300 text-sky-600 shadow-sm focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900"
                                                        >
                                                        {{ __('Fumatore abituale') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </section>

                                        <section id="manual-parametri" data-section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                                            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-gray-100 pb-4 dark:border-gray-700/60">
                                                <div>
                                                    <p class="text-xs font-semibold uppercase tracking-wide text-sky-600 dark:text-sky-400">{{ __('Sezione 2') }}</p>
                                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                                        {{ __('Parametri clinici di base') }}
                                                    </h3>
                                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                                        {{ __('Raccogli i valori più recenti di riferimento per BMI, glicemia e profilo pressorio.') }}
                                                    </p>
```
                                            </div>
                                            <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                                                <div>
                                                    <label for="bmi" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ __('BMI') }}
                                                    </label>
                                                    <input
                                                        type="number"
                                                        step="0.1"
                                                        min="10"
                                                        max="80"
                                                        id="bmi"
                                                        name="bmi"
                                                        value="{{ old('bmi') }}"
                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >
                                                </div>
                                                <div>
                                                    <label for="hba1c" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ __('HbA1c (%)') }}
                                                    </label>
                                                    <input
                                                        type="number"
                                                        step="0.1"
                                                        min="3"
                                                        max="18"
                                                        id="hba1c"
                                                        name="hba1c"
                                                        value="{{ old('hba1c') }}"
                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >
                                                </div>
                                                <div>
                                                    <label for="fasting_glucose" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ __('Glicemia a digiuno (mg/dL)') }}
                                                    </label>
                                                    <input
                                                        type="number"
                                                        min="40"
                                                        max="600"
                                                        id="fasting_glucose"
                                                        name="fasting_glucose"
                                                        value="{{ old('fasting_glucose') }}"
                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >
                                                </div>
                                                <div>
                                                    <label for="sbp" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ __('Pressione sistolica (mmHg)') }}
                                                    </label>
                                                    <input
                                                        type="number"
                                                        min="70"
                                                        max="240"
                                                        id="sbp"
                                                        name="sbp"
                                                        value="{{ old('sbp') }}"
                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >
                                                </div>
                                                <div>
                                                    <label for="dbp" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ __('Pressione diastolica (mmHg)') }}
                                                    </label>
                                                    <input
                                                        type="number"
                                                        min="40"
                                                        max="140"
                                                        id="dbp"
                                                        name="dbp"
                                                        value="{{ old('dbp') }}"
                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >
                                                </div>
                                                <div>
                                                    <label for="cholesterol" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ __('Colesterolo totale (mg/dL)') }}
                                                    </label>
                                                    <input
                                                        type="number"
                                                        min="70"
                                                        max="400"
                                                        id="cholesterol"
                                                        name="cholesterol"
                                                        value="{{ old('cholesterol') }}"
                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >
                                                </div>
                                            </div>
                                        </section>

                                        <section id="manual-referto" data-section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                                            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-gray-100 pb-4 dark:border-gray-700/60">
                                                <div>
                                                    <p class="text-xs font-semibold uppercase tracking-wide text-sky-600 dark:text-sky-400">{{ __('Sezione 3') }}</p>
                                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                                        {{ __('Referto clinico diabetologico') }}
                                                    </h3>
                                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                                        {{ __('Annota gli ultimi esami di laboratorio utili al follow-up metabolico.') }}
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
                                                <div class="space-y-4">
                                                    <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-4 dark:border-gray-700 dark:bg-gray-900/30">
                                                        <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">{{ __('HbA1c') }}</p>
                                                        <div class="mt-2 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                                            <div>
                                                                <label for="hba1c_date" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                    {{ __('Data esame') }}
                                                                </label>
                                                                <input
                                                                    type="date"
                                                                    id="hba1c_date"
                                                                    name="hba1c_date"
                                                                    value="{{ old('hba1c_date') }}"
                                                                    class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                >
                                                            </div>
                                                            <div>
                                                                <label for="hba1c_previous_value" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                    {{ __('Valore precedente (%)') }}
                                                                </label>
                                                                <input
                                                                    type="number"
                                                                    step="0.1"
                                                                    min="3"
                                                                    max="18"
                                                                    id="hba1c_previous_value"
                                                                    name="hba1c_previous_value"
                                                                    value="{{ old('hba1c_previous_value') }}"
                                                                    class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                >
                                                            </div>
                                                            <div>
                                                                <label for="hba1c_previous_date" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                    {{ __('Data precedente') }}
                                                                </label>
                                                                <input
                                                                    type="date"
                                                                    id="hba1c_previous_date"
                                                                    name="hba1c_previous_date"
                                                                    value="{{ old('hba1c_previous_date') }}"
                                                                    class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                >
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-4 dark:border-gray-700 dark:bg-gray-900/30">
                                                        <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">{{ __('Rapporto albumina/creatinina (UACR)') }}</p>
                                                        <div class="mt-2 grid grid-cols-1 gap-4 sm:grid-cols-3">
                                                            <div>
                                                                <label for="uacr_value" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                    {{ __('Valore (mg/g)') }}
                                                                </label>
                                                                <input
                                                                    type="number"
                                                                    step="0.1"
                                                                    min="0"
                                                                    max="500"
                                                                    id="uacr_value"
                                                                    name="uacr_value"
                                                                    value="{{ old('uacr_value') }}"
                                                                    class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                >
                                                            </div>
                                                            <div>
                                                                <label for="uacr_date" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                    {{ __('Data esame') }}
                                                                </label>
                                                                <input
                                                                    type="date"
                                                                    id="uacr_date"
                                                                    name="uacr_date"
                                                                    value="{{ old('uacr_date') }}"
                                                                    class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                >
                                                            </div>
                                                            <div>
                                                                <label for="uacr_category" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                    {{ __('Categoria') }}
                                                                </label>
                                                                <select
                                                                    id="uacr_category"
                                                                    name="uacr_category"
                                                                    class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                >
                                                                    <option value="">{{ __('Seleziona') }}</option>
                                                                    <option value="Normoalbuminuria" @selected(old('uacr_category') === 'Normoalbuminuria')>{{ __('Normoalbuminuria') }}</option>
                                                                    <option value="Microalbuminuria" @selected(old('uacr_category') === 'Microalbuminuria')>{{ __('Microalbuminuria') }}</option>
                                                                    <option value="Macroalbuminuria" @selected(old('uacr_category') === 'Macroalbuminuria')>{{ __('Macroalbuminuria') }}</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="space-y-4">
                                                    <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-4 dark:border-gray-700 dark:bg-gray-900/30">
                                                        <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">{{ __('Profilo lipidico') }}</p>
                                                        <div class="mt-2 grid grid-cols-1 gap-4">
                                                            <div>
                                                                <label for="lipid_date" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                    {{ __('Data esame') }}
                                                                </label>
                                                                <input
                                                                    type="date"
                                                                    id="lipid_date"
                                                                    name="lipid_date"
                                                                    value="{{ old('lipid_date') }}"
                                                                    class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                >
                                                            </div>
                                                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                                                <div>
                                                                    <label for="lipid_total" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                        {{ __('Colesterolo totale (mg/dL)') }}
                                                                    </label>
                                                                    <input
                                                                        type="number"
                                                                        min="70"
                                                                        max="400"
                                                                        id="lipid_total"
                                                                        name="lipid_total"
                                                                        value="{{ old('lipid_total') }}"
                                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                    >
                                                                </div>
                                                                <div>
                                                                    <label for="lipid_ldl" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                        {{ __('LDL (mg/dL)') }}
                                                                    </label>
                                                                    <input
                                                                        type="number"
                                                                        min="40"
                                                                        max="250"
                                                                        id="lipid_ldl"
                                                                        name="lipid_ldl"
                                                                        value="{{ old('lipid_ldl') }}"
                                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                    >
                                                                </div>
                                                                <div>
                                                                    <label for="lipid_hdl" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                        {{ __('HDL (mg/dL)') }}
                                                                    </label>
                                                                    <input
                                                                        type="number"
                                                                        min="20"
                                                                        max="140"
                                                                        id="lipid_hdl"
                                                                        name="lipid_hdl"
                                                                        value="{{ old('lipid_hdl') }}"
                                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                    >
                                                                </div>
                                                                <div>
                                                                    <label for="lipid_triglycerides" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                        {{ __('Trigliceridi (mg/dL)') }}
                                                                    </label>
                                                                    <input
                                                                        type="number"
                                                                        min="40"
                                                                        max="600"
                                                                        id="lipid_triglycerides"
                                                                        name="lipid_triglycerides"
                                                                        value="{{ old('lipid_triglycerides') }}"
                                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                    >
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-4 dark:border-gray-700 dark:bg-gray-900/30">
                                                        <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">{{ __('Funzione renale') }}</p>
                                                        <div class="mt-2 grid grid-cols-1 gap-4">
                                                            <div>
                                                                <label for="renal_date" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                    {{ __('Data esame') }}
                                                                </label>
                                                                <input
                                                                    type="date"
                                                                    id="renal_date"
                                                                    name="renal_date"
                                                                    value="{{ old('renal_date') }}"
                                                                    class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                >
                                                            </div>
                                                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                                                <div>
                                                                    <label for="renal_creatinine" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                        {{ __('Creatinina (mg/dL)') }}
                                                                    </label>
                                                                    <input
                                                                        type="number"
                                                                        step="0.01"
                                                                        min="0"
                                                                        max="10"
                                                                        id="renal_creatinine"
                                                                        name="renal_creatinine"
                                                                        value="{{ old('renal_creatinine') }}"
                                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                    >
                                                                </div>
                                                                <div>
                                                                    <label for="renal_egfr" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                        {{ __('eGFR (mL/min/1.73m²)') }}
                                                                    </label>
                                                                    <input
                                                                        type="number"
                                                                        min="5"
                                                                        max="150"
                                                                        id="renal_egfr"
                                                                        name="renal_egfr"
                                                                        value="{{ old('renal_egfr') }}"
                                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                    >
                                                                </div>
                                                                <div>
                                                                    <label for="renal_urea" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                        {{ __('Azotemia (mg/dL)') }}
                                                                    </label>
                                                                    <input
                                                                        type="number"
                                                                        min="5"
                                                                        max="200"
                                                                        id="renal_urea"
                                                                        name="renal_urea"
                                                                        value="{{ old('renal_urea') }}"
                                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                    >
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-4 dark:border-gray-700 dark:bg-gray-900/30">
                                                        <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">{{ __('Funzione epatica') }}</p>
                                                        <div class="mt-2 grid grid-cols-1 gap-4">
                                                            <div>
                                                                <label for="liver_date" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                    {{ __('Data esame') }}
                                                                </label>
                                                                <input
                                                                    type="date"
                                                                    id="liver_date"
                                                                    name="liver_date"
                                                                    value="{{ old('liver_date') }}"
                                                                    class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                >
                                                            </div>
                                                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                                                <div>
                                                                    <label for="liver_alt" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                        {{ __('ALT (U/L)') }}
                                                                    </label>
                                                                    <input
                                                                        type="number"
                                                                        min="0"
                                                                        max="400"
                                                                        id="liver_alt"
                                                                        name="liver_alt"
                                                                        value="{{ old('liver_alt') }}"
                                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                    >
                                                                </div>
                                                                <div>
                                                                    <label for="liver_ast" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                        {{ __('AST (U/L)') }}
                                                                    </label>
                                                                    <input
                                                                        type="number"
                                                                        min="0"
                                                                        max="400"
                                                                        id="liver_ast"
                                                                        name="liver_ast"
                                                                        value="{{ old('liver_ast') }}"
                                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                    >
                                                                </div>
                                                                <div>
                                                                    <label for="liver_gamma_gt" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                        {{ __('Gamma GT (U/L)') }}
                                                                    </label>
                                                                    <input
                                                                        type="number"
                                                                        min="0"
                                                                        max="600"
                                                                        id="liver_gamma_gt"
                                                                        name="liver_gamma_gt"
                                                                        value="{{ old('liver_gamma_gt') }}"
                                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                    >
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>

                                        <section id="manual-screening" data-section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                                            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-gray-100 pb-4 dark:border-gray-700/60">
                                                <div>
                                                    <p class="text-xs font-semibold uppercase tracking-wide text-sky-600 dark:text-sky-400">{{ __('Sezione 4') }}</p>
                                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                                        {{ __('Screening complicanze') }}
                                                    </h3>
                                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                                        {{ __('Registra gli ultimi controlli oculistici e del piede per monitorare le complicanze.') }}
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="mt-6 space-y-6">
                                                <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-4 dark:border-gray-700 dark:bg-gray-900/30">
                                                    <label for="screening_ocular_result" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ __('Esame del fondo oculare (referto)') }}
                                                    </label>
                                                    <textarea
                                                        id="screening_ocular_result"
                                                        name="screening_ocular_result"
                                                        rows="2"
                                                        class="mt-2 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >{{ old('screening_ocular_result') }}</textarea>
                                                    <div class="mt-3 grid grid-cols-1 sm:grid-cols-2">
                                                        <div>
                                                            <label for="screening_ocular_date" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                {{ __('Data esame') }}
                                                            </label>
                                                            <input
                                                                type="date"
                                                                id="screening_ocular_date"
                                                                name="screening_ocular_date"
                                                                value="{{ old('screening_ocular_date') }}"
                                                                class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                            >
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-4 dark:border-gray-700 dark:bg-gray-900/30">
                                                    <label for="screening_foot_result" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ __('Esame del piede (referto)') }}
                                                    </label>
                                                    <textarea
                                                        id="screening_foot_result"
                                                        name="screening_foot_result"
                                                        rows="2"
                                                        class="mt-2 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >{{ old('screening_foot_result') }}</textarea>
                                                    <div class="mt-3 grid grid-cols-1 sm:grid-cols-2">
                                                        <div>
                                                            <label for="screening_foot_date" class="block text-xs font-medium text-gray-500 dark:text-gray-400">
                                                                {{ __('Data esame') }}
                                                            </label>
                                                            <input
                                                                type="date"
                                                                id="screening_foot_date"
                                                                name="screening_foot_date"
                                                                value="{{ old('screening_foot_date') }}"
                                                                class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                            >
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>
                                        <section id="manual-terapie" data-section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                                            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-gray-100 pb-4 dark:border-gray-700/60">
                                                <div>
                                                    <p class="text-xs font-semibold uppercase tracking-wide text-sky-600 dark:text-sky-400">{{ __('Sezione 5') }}</p>
                                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                                        {{ __('Terapia farmacologica') }}
                                                    </h3>
                                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                                        {{ __('Dettaglia i farmaci in uso, le posologie e le eventuali allergie note.') }}
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="mt-6 space-y-6">
                                                <div>
                                                    <label for="therapy" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ __('Sintesi terapia corrente (opzionale)') }}
                                                    </label>
                                                    <input
                                                        type="text"
                                                        id="therapy"
                                                        name="therapy"
                                                        value="{{ old('therapy') }}"
                                                        maxlength="255"
                                                        placeholder="{{ __('Es. Terapia combinata metformina + insulina basale') }}"
                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >
                                                </div>

                                                <div>
                                                    <div class="flex flex-wrap items-center justify-between gap-3">
                                                        <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">
                                                            {{ __('Farmaci in terapia') }}
                                                        </p>
                                                        <button
                                                            type="button"
                                                            data-medication-add
                                                            class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-3 py-1.5 text-xs font-semibold uppercase tracking-wide text-white shadow-sm transition hover:bg-emerald-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                                                        >
                                                            {{ __('Aggiungi farmaco') }}
                                                        </button>
                                                    </div>
                                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                        {{ __('Inserisci uno o più farmaci specificando nome commerciale/principio attivo, dosaggio e modalità di assunzione.') }}
                                                    </p>

                                                    <div data-medication-wrapper class="mt-4 space-y-4">
                                                        @foreach ($medications as $index => $medication)
                                                            @php
                                                                $rowId = "therapy_medications_{$index}";
                                                            @endphp
                                                            <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-4 dark:border-gray-700 dark:bg-gray-900/30" data-medication-row data-index="{{ $index }}">
                                                                <div class="flex flex-wrap items-center justify-between gap-3">
                                                                    <h4 class="text-sm font-semibold text-gray-800 dark:text-gray-100" data-medication-label data-label-template="{{ __('Farmaco :numero') }}">
                                                                        {{ __('Farmaco :numero', ['numero' => $loop->iteration]) }}
                                                                    </h4>
                                                                    <button
                                                                        type="button"
                                                                        data-medication-remove
                                                                        class="inline-flex items-center gap-2 text-xs font-semibold text-rose-600 transition hover:text-rose-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 dark:text-rose-400"
                                                                    >
                                                                        {{ __('Rimuovi') }}
                                                                    </button>
                                                                </div>
                                                                <div class="mt-3 grid grid-cols-1 gap-4 md:grid-cols-3">
                                                                    <div>
                                                                        <label for="{{ $rowId }}_name" data-medication-label-for="name" class="block text-xs font-medium text-gray-600 dark:text-gray-400">
                                                                            {{ __('Nome del farmaco') }}
                                                                        </label>
                                                                        <input
                                                                            type="text"
                                                                            id="{{ $rowId }}_name"
                                                                            name="therapy_medications[{{ $index }}][name]"
                                                                            data-medication-field="name"
                                                                            value="{{ $medication['name'] ?? '' }}"
                                                                            placeholder="{{ __('Es. Metformina') }}"
                                                                            class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                        >
                                                                    </div>
                                                                    <div>
                                                                        <label for="{{ $rowId }}_dose" data-medication-label-for="dose" class="block text-xs font-medium text-gray-600 dark:text-gray-400">
                                                                            {{ __('Dosaggio') }}
                                                                        </label>
                                                                        <input
                                                                            type="text"
                                                                            id="{{ $rowId }}_dose"
                                                                            name="therapy_medications[{{ $index }}][dose]"
                                                                            data-medication-field="dose"
                                                                            value="{{ $medication['dose'] ?? '' }}"
                                                                            placeholder="{{ __('Es. 850 mg') }}"
                                                                            class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                        >
                                                                    </div>
                                                                    <div>
                                                                        <label for="{{ $rowId }}_schedule" data-medication-label-for="schedule" class="block text-xs font-medium text-gray-600 dark:text-gray-400">
                                                                            {{ __('Somministrazione') }}
                                                                        </label>
                                                                        <input
                                                                            type="text"
                                                                            id="{{ $rowId }}_schedule"
                                                                            name="therapy_medications[{{ $index }}][schedule]"
                                                                            data-medication-field="schedule"
                                                                            value="{{ $medication['schedule'] ?? '' }}"
                                                                            placeholder="{{ __('Es. 1 cpr mattina e sera') }}"
                                                                            class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                                        >
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div>
                                                    <label for="therapy_allergies" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ __('Allergie o intolleranze') }}
                                                    </label>
                                                    <input
                                                        type="text"
                                                        id="therapy_allergies"
                                                        name="therapy_allergies"
                                                        value="{{ old('therapy_allergies') }}"
                                                        placeholder="{{ __('Es. Allergia alla penicillina') }}"
                                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >
                                                </div>
                                            </div>

                                            <template id="medication-row-template">
                                                <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-4 dark:border-gray-700 dark:bg-gray-900/30" data-medication-row>
                                                    <div class="flex flex-wrap items-center justify-between gap-3">
                                                        <h4 class="text-sm font-semibold text-gray-800 dark:text-gray-100" data-medication-label data-label-template="{{ __('Farmaco :numero') }}">{{ __('Nuovo farmaco') }}</h4>
                                                        <button
                                                            type="button"
                                                            data-medication-remove
                                                            class="inline-flex items-center gap-2 text-xs font-semibold text-rose-600 transition hover:text-rose-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 dark:text-rose-400"
                                                        >
                                                            {{ __('Rimuovi') }}
                                                        </button>
                                                    </div>
                                                    <div class="mt-3 grid grid-cols-1 gap-4 md:grid-cols-3">
                                                        <div>
                                                            <label data-medication-label-for="name" class="block text-xs font-medium text-gray-600 dark:text-gray-400">
                                                                {{ __('Nome del farmaco') }}
                                                            </label>
                                                            <input
                                                                type="text"
                                                                data-medication-field="name"
                                                                placeholder="{{ __('Es. Metformina') }}"
                                                                class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                            >
                                                        </div>
                                                        <div>
                                                            <label data-medication-label-for="dose" class="block text-xs font-medium text-gray-600 dark:text-gray-400">
                                                                {{ __('Dosaggio') }}
                                                            </label>
                                                            <input
                                                                type="text"
                                                                data-medication-field="dose"
                                                                placeholder="{{ __('Es. 850 mg') }}"
                                                                class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                            >
                                                        </div>
                                                        <div>
                                                            <label data-medication-label-for="schedule" class="block text-xs font-medium text-gray-600 dark:text-gray-400">
                                                                {{ __('Somministrazione') }}
                                                            </label>
                                                            <input
                                                                type="text"
                                                                data-medication-field="schedule"
                                                                placeholder="{{ __('Es. 1 cpr mattina e sera') }}"
                                                                class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                            >
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                        </section>

                                        <section id="manual-note" data-section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                                            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-gray-100 pb-4 dark:border-gray-700/60">
                                                <div>
                                                    <p class="text-xs font-semibold uppercase tracking-wide text-sky-600 dark:text-sky-400">{{ __('Sezione 6') }}</p>
                                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                                        {{ __('Note aggiuntive') }}
                                                    </h3>
                                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                                        {{ __('Aggiungi eventuali osservazioni o indicazioni operative da ricordare al prossimo controllo.') }}
                                                    </p>
                                                </div>
                                            </div>
                                            <textarea
                                                id="notes"
                                                name="notes"
                                                rows="4"
                                                class="mt-6 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                            >{{ old('notes') }}</textarea>
                                        </section>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div id="import-section" class="{{ $mode === 'import' ? '' : 'hidden' }}">
                            <div class="space-y-6">
                                <div class="rounded-2xl border border-sky-200 bg-sky-50 p-6 text-sm text-sky-800 dark:border-sky-900/50 dark:bg-sky-900/20 dark:text-sky-100">
                                    <h3 class="text-base font-semibold text-sky-900 dark:text-sky-100">
                                        {{ __('Importa elenco pazienti da file CSV/TXT') }}
                                    </h3>
                                    <p class="mt-2">
                                        {{ __('Prepara un file con intestazione e campi separati da virgola o punto e virgola nel seguente ordine consigliato:') }}
                                    </p>
                                    <div class="mt-4 grid gap-4 text-xs sm:grid-cols-2 lg:grid-cols-3">
                                        <ul class="space-y-1">
                                            <li>{{ __('first_name, last_name, gender, age, birth_date (YYYY-MM-DD), fiscal_code, diagnosis, last_visit_at (YYYY-MM-DD), email') }}</li>
                                            <li>{{ __('bmi, hba1c, hba1c_date, hba1c_previous_value, hba1c_previous_date, fasting_glucose, sbp, dbp, cholesterol, smoker') }}</li>
                                        </ul>
                                        <ul class="space-y-1">
                                            <li>{{ __('uacr_value, uacr_date, uacr_category, lipid_date, lipid_total, lipid_ldl, lipid_hdl, lipid_triglycerides') }}</li>
                                            <li>{{ __('renal_date, renal_creatinine, renal_egfr, renal_urea, liver_date, liver_alt, liver_ast, liver_gamma_gt') }}</li>
                                        </ul>
                                        <ul class="space-y-1">
                                            <li>{{ __('screening_ocular_result, screening_ocular_date, screening_foot_result, screening_foot_date') }}</li>
                                            <li>{{ __('therapy_medications, therapy_allergies, notes') }}</li>
                                        </ul>
                                    </div>
                                    <p class="mt-4 text-xs text-sky-700 dark:text-sky-200/80">
                                        {{ __('Formato consigliato per il campo therapy_medications: "Farmaco|Dose|Somministrazione;Altro farmaco|Dose|Somministrazione".') }}
                                    </p>
                                </div>

                                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                                    <label for="patient_file" class="block text-sm font-semibold text-gray-800 dark:text-gray-100">
                                        {{ __('Carica il file') }}
                                    </label>
                                    <input
                                        type="file"
                                        id="patient_file"
                                        name="patient_file"
                                        accept=".csv,.txt"
                                        class="sr-only"
                                    >
                                    <label for="patient_file" class="mt-3 flex cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50 px-6 py-10 text-center text-sm font-semibold text-gray-600 transition hover:border-sky-400 hover:text-sky-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 dark:border-gray-600 dark:bg-gray-900/30 dark:text-gray-200">
                                        <span class="text-base">{{ __('Seleziona o trascina qui il file') }}</span>
                                        <span class="mt-1 text-xs font-normal text-gray-500 dark:text-gray-400">{{ __('Formati supportati: CSV, TXT') }}</span>
                                    </label>
                                    <p data-file-output class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                                        {{ __('Nessun file selezionato') }}
                                    </p>
                                    @error('patient_file')
                                        <p class="mt-2 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

<div class="flex items-center justify-end gap-3 pt-4">
                            <a
                                href="{{ route('patients.index') }}"
                                class="inline-flex items-center rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-600 transition hover:border-gray-400 hover:text-gray-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 dark:border-gray-700 dark:text-gray-300 dark:hover:border-gray-500 dark:hover:text-gray-100 dark:focus:ring-offset-gray-900"
                            >
                                {{ __('Annulla') }}
                            </a>
                            <button
                                type="submit"
                                id="patient-submit-button"
                                class="inline-flex items-center rounded-md border border-transparent bg-emerald-600 px-4 py-2 text-sm font-semibold uppercase tracking-wide text-white transition hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900"
                            >
                                {{ $mode === 'import' ? __('Importa file') : __('Salva paziente') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modeInput = document.getElementById('patient-form-mode');
            const manualSection = document.getElementById('manual-section');
            const importSection = document.getElementById('import-section');
            const submitButton = document.getElementById('patient-submit-button');
            const toggles = document.querySelectorAll('.mode-toggle');
            const sectionLinks = document.querySelectorAll('[data-section-link]');
            const sections = manualSection ? manualSection.querySelectorAll('[data-section]') : [];
            const medicationWrapper = manualSection ? manualSection.querySelector('[data-medication-wrapper]') : null;
            const medicationTemplate = manualSection ? manualSection.querySelector('#medication-row-template') : null;
            const addMedicationButton = manualSection ? manualSection.querySelector('[data-medication-add]') : null;
            const fileInput = document.getElementById('patient_file');
            const fileOutput = document.querySelector('[data-file-output]');
            const modeLabels = {
                manual: '{{ addslashes(__('Salva paziente')) }}',
                import: '{{ addslashes(__('Importa file')) }}',
            };

            if (!modeInput || !manualSection || !importSection) {
                return;
            }

            const setDisabled = (container, disabled) => {
                if (!container) {
                    return;
                }
                container.querySelectorAll('input, select, textarea').forEach((element) => {
                    if (element.id === 'patient-form-mode') {
                        return;
                    }
                    if (disabled) {
                        element.setAttribute('disabled', 'disabled');
                    } else {
                        element.removeAttribute('disabled');
                    }
                });
            };

            toggles.forEach((button) => {
                if (!button.dataset.defaultClass) {
                    button.dataset.defaultClass = button.className;
                }
            });

            sectionLinks.forEach((link) => {
                if (!link.dataset.defaultClass) {
                    link.dataset.defaultClass = link.className;
                }
                const badge = link.querySelector('.section-index');
                if (badge && !badge.dataset.defaultClass) {
                    badge.dataset.defaultClass = badge.className;
                }
            });

            let currentSectionId = sections.length ? sections[0].id : null;

            const setActiveSection = (sectionId) => {
                if (!sectionId) {
                    return;
                }
                currentSectionId = sectionId;
                sectionLinks.forEach((link) => {
                    const isActive = link.dataset.sectionLink === sectionId;
                    if (link.dataset.defaultClass) {
                        link.className = link.dataset.defaultClass;
                    }
                    link.setAttribute('aria-current', isActive ? 'true' : 'false');
                    if (isActive) {
                        link.classList.remove('text-gray-600', 'dark:text-gray-300');
                        link.classList.add('bg-sky-600', 'text-white', 'shadow-sm', 'dark:bg-sky-500', 'dark:text-white');
                    }
                    const badge = link.querySelector('.section-index');
                    if (badge) {
                        if (badge.dataset.defaultClass) {
                            badge.className = badge.dataset.defaultClass;
                        }
                        if (isActive) {
                            badge.classList.remove('bg-gray-100', 'text-gray-600', 'dark:bg-gray-700', 'dark:text-gray-300');
                            badge.classList.add('bg-sky-600', 'text-white', 'dark:bg-sky-500', 'dark:text-white');
                        }
                    }
                });
            };

            const scrollToSection = (sectionId) => {
                if (!manualSection) {
                    return;
                }
                const target = manualSection.querySelector(`#${sectionId}`);
                if (!target) {
                    return;
                }
                const offset = 96;
                const top = window.scrollY + target.getBoundingClientRect().top - offset;
                window.scrollTo({ top, behavior: 'smooth' });
            };

            sectionLinks.forEach((link) => {
                link.addEventListener('click', (event) => {
                    event.preventDefault();
                    const sectionId = link.dataset.sectionLink;
                    if (!sectionId) {
                        return;
                    }
                    scrollToSection(sectionId);
                    setActiveSection(sectionId);
                });
            });

            let observer;
            if ('IntersectionObserver' in window && sections.length) {
                observer = new IntersectionObserver(
                    (entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                setActiveSection(entry.target.id);
                            }
                        });
                    },
                    {
                        rootMargin: '-45% 0px -45%',
                        threshold: 0.1,
                    },
                );

                sections.forEach((section) => observer.observe(section));
            }

            const updateMedicationRemoveState = () => {
                if (!medicationWrapper) {
                    return;
                }
                const rows = medicationWrapper.querySelectorAll('[data-medication-row]');
                const disable = rows.length <= 1;
                rows.forEach((row) => {
                    const removeButton = row.querySelector('[data-medication-remove]');
                    if (!removeButton) {
                        return;
                    }
                    removeButton.disabled = disable;
                    removeButton.classList.toggle('pointer-events-none', disable);
                    removeButton.classList.toggle('opacity-40', disable);
                });
            };

            const renumberMedicationRows = () => {
                if (!medicationWrapper) {
                    return;
                }
                const rows = Array.from(medicationWrapper.querySelectorAll('[data-medication-row]'));
                rows.forEach((row, index) => {
                    row.dataset.index = index;
                    const label = row.querySelector('[data-medication-label]');
                    if (label) {
                        const template = label.dataset.labelTemplate || label.textContent || '';
                        label.textContent = template.replace(':numero', index + 1);
                    }
                    row.querySelectorAll('[data-medication-field]').forEach((field) => {
                        const fieldType = field.dataset.medicationField;
                        if (!fieldType) {
                            return;
                        }
                        field.name = `therapy_medications[${index}][${fieldType}]`;
                        field.id = `therapy_medications_${index}_${fieldType}`;
                    });
                    row.querySelectorAll('[data-medication-label-for]').forEach((labelEl) => {
                        const fieldType = labelEl.dataset.medicationLabelFor;
                        if (!fieldType) {
                            return;
                        }
                        labelEl.htmlFor = `therapy_medications_${index}_${fieldType}`;
                    });
                });
                updateMedicationRemoveState();
            };

            const addMedicationRow = () => {
                if (!medicationTemplate || !medicationWrapper) {
                    return;
                }
                const fragment = medicationTemplate.content.cloneNode(true);
                medicationWrapper.appendChild(fragment);
                renumberMedicationRows();
                const rows = medicationWrapper.querySelectorAll('[data-medication-row]');
                const lastRow = rows[rows.length - 1];
                const firstField = lastRow ? lastRow.querySelector('[data-medication-field=\"name\"]') : null;
                if (firstField) {
                    firstField.focus();
                }
            };

            if (addMedicationButton) {
                addMedicationButton.addEventListener('click', addMedicationRow);
            }

            if (medicationWrapper) {
                medicationWrapper.addEventListener('click', (event) => {
                    const removeButton = event.target.closest('[data-medication-remove]');
                    if (!removeButton) {
                        return;
                    }
                    const row = removeButton.closest('[data-medication-row]');
                    if (!row) {
                        return;
                    }
                    row.remove();
                    renumberMedicationRows();
                });

                renumberMedicationRows();
            }

            if (fileInput && fileOutput) {
                const defaultText = fileOutput.textContent;
                fileInput.addEventListener('change', () => {
                    if (fileInput.files && fileInput.files.length) {
                        const names = Array.from(fileInput.files).map((file) => file.name).join(', ');
                        fileOutput.textContent = names;
                    } else if (typeof defaultText === 'string') {
                        fileOutput.textContent = defaultText;
                    }
                });
            }

            const setMode = (mode) => {
                modeInput.value = mode;
                const isManual = mode === 'manual';

                manualSection.classList.toggle('hidden', !isManual);
                importSection.classList.toggle('hidden', isManual);

                setDisabled(manualSection, !isManual);
                setDisabled(importSection, isManual);

                toggles.forEach((button) => {
                    if (button.dataset.defaultClass) {
                        button.className = button.dataset.defaultClass;
                    }
                    const active = button.dataset.patientMode === mode;
                    button.setAttribute('aria-pressed', active ? 'true' : 'false');
                    if (active) {
                        button.classList.remove('text-gray-600', 'dark:text-gray-300');
                        button.classList.add('bg-sky-600', 'text-white', 'shadow-sm', 'dark:bg-sky-500', 'dark:text-white');
                    }
                });

                if (submitButton) {
                    submitButton.textContent = modeLabels[mode] || modeLabels.manual;
                }

                if (isManual && sections.length) {
                    const targetId = currentSectionId && manualSection.querySelector(`#${currentSectionId}`) ? currentSectionId : sections[0].id;
                    setActiveSection(targetId);
                }
            };

            toggles.forEach((button) => {
                button.addEventListener('click', () => setMode(button.dataset.patientMode));
            });

            setMode(modeInput.value || 'manual');
        });
    </script>
</x-app-layout>
