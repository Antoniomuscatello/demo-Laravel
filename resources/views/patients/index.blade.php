<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Elenco Pazienti') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if (session('status'))
                        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-100/80 px-4 py-3 text-sm text-emerald-900 dark:border-emerald-900/50 dark:bg-emerald-900/40 dark:text-emerald-200">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="GET" action="{{ route('patients.index') }}" class="mb-6 space-y-4">
                        <div>
                            <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ __('Cerca paziente') }}
                            </label>
                            <div class="mt-1 flex flex-col gap-3 sm:flex-row sm:items-center">
                                <input
                                    type="search"
                                    id="search"
                                    name="q"
                                    value="{{ $search }}"
                                    placeholder="Nome, cognome, codice fiscale, diagnosi"
                                    class="flex-1 rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                >
                                <select
                                    name="gender"
                                    class="rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                >
                                    <option value="">{{ __('Tutti i sessi') }}</option>
                                    <option value="F" @selected($genderFilter === 'F')>F</option>
                                    <option value="M" @selected($genderFilter === 'M')>M</option>
                                </select>
                                <button
                                    type="submit"
                                    class="inline-flex items-center rounded-md border border-transparent bg-sky-600 px-4 py-2 text-sm font-semibold uppercase tracking-wide text-white transition hover:bg-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900"
                                >
                                    {{ __('Cerca') }}
                                </button>
                                @if ($search !== '' || in_array($genderFilter, ['F', 'M'], true))
                                    <a
                                        href="{{ route('patients.index') }}"
                                        class="inline-flex items-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-600 transition hover:border-gray-400 hover:text-gray-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 dark:border-gray-700 dark:text-gray-300 dark:hover:border-gray-500 dark:hover:text-gray-100 dark:focus:ring-offset-gray-900"
                                    >
                                        {{ __('Azzera') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                        @if ($search !== '' || in_array($genderFilter, ['F', 'M'], true))
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                {{ __('Filtri attivi:') }}
                                @if ($search !== '')
                                    <span class="font-semibold">{{ __('Testo') }}:</span> {{ $search }}
                                @endif
                                @if (in_array($genderFilter, ['F', 'M'], true))
                                    <span class="font-semibold ms-2">{{ __('Sesso') }}:</span>
                                    {{ $genderFilter }}
                                @endif
                            </p>
                        @endif
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-2 text-left font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">#</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">{{ __('Nome') }}</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">{{ __('Cognome') }}</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">{{ __('Sesso') }}</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">{{ __('Età') }}</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">{{ __('Codice Fiscale') }}</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">{{ __('Diagnosi') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($patients as $patient)
                                    <tr>
                                        <td class="px-4 py-2">{{ $patient->id }}</td>
                                        <td class="px-4 py-2">
                                            <a
                                                href="{{ route('patients.show', $patient) }}"
                                                class="font-semibold text-sky-600 hover:text-sky-500 dark:text-sky-400 dark:hover:text-sky-300"
                                            >
                                                {{ $patient->first_name }}
                                            </a>
                                        </td>
                                        <td class="px-4 py-2">
                                            <a
                                                href="{{ route('patients.show', $patient) }}"
                                                class="font-semibold text-sky-600 hover:text-sky-500 dark:text-sky-400 dark:hover:text-sky-300"
                                            >
                                                {{ $patient->last_name }}
                                            </a>
                                        </td>
                                        <td class="px-4 py-2">
                                            {{ $patient->gender ? strtoupper($patient->gender) : '–' }}
                                        </td>
                                        <td class="px-4 py-2">{{ $patient->age }}</td>
                                        <td class="px-4 py-2 font-mono">{{ $patient->fiscal_code }}</td>
                                        <td class="px-4 py-2">{{ $patient->diagnosis }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-4 text-center text-gray-500 dark:text-gray-300">
                                            @if ($search !== '')
                                                {{ __('Nessun paziente trovato per la ricerca.') }}
                                            @else
                                                {{ __('Nessun paziente presente. Esegui le migrazioni e i seeder.') }}
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
