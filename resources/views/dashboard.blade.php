<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Gestione appuntamenti') }}
        </h2>
    </x-slot>

    @php
        $statusStyles = [
            'scheduled' => 'bg-sky-100 text-sky-800 dark:bg-sky-900/40 dark:text-sky-200',
            'completed' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200',
            'cancelled' => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-200',
        ];

        $weekdayLabels = ['Lun', 'Mar', 'Mer', 'Gio', 'Ven', 'Sab', 'Dom'];
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto space-y-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-100/80 p-4 text-sm text-emerald-900 dark:border-emerald-900/50 dark:bg-emerald-900/40 dark:text-emerald-200">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg border border-rose-200 bg-rose-100/80 p-4 text-sm text-rose-900 dark:border-rose-900/50 dark:bg-rose-900/40 dark:text-rose-200">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
                <div class="xl:col-span-2 rounded-lg bg-white shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                            {{ __('Nuovo appuntamento') }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Pianifica rapidamente un incontro scegliendo un paziente e una data.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('appointments.store') }}" class="space-y-4 px-6 py-6">
                        @csrf
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="patient_id">
                                    {{ __('Paziente') }}
                                </label>
                                <select
                                    id="patient_id"
                                    name="patient_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                    required
                                >
                                    <option value="">{{ __('Seleziona un paziente') }}</option>
                                    @foreach ($patients as $patient)
                                        <option value="{{ $patient->id }}" @selected(old('patient_id') == $patient->id)>
                                            {{ $patient->last_name }} {{ $patient->first_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="type">
                                    {{ __('Tipo di visita (opzionale)') }}
                                </label>
                                <input
                                    id="type"
                                    name="type"
                                    type="text"
                                    value="{{ old('type') }}"
                                    placeholder="Es. Controllo periodico"
                                    class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="scheduled_for_date">
                                    {{ __('Data') }}
                                </label>
                                <input
                                    id="scheduled_for_date"
                                    name="scheduled_for_date"
                                    type="date"
                                    value="{{ old('scheduled_for_date', now()->format('Y-m-d')) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                    required
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="scheduled_for_time">
                                    {{ __('Ora') }}
                                </label>
                                <input
                                    id="scheduled_for_time"
                                    name="scheduled_for_time"
                                    type="time"
                                    value="{{ old('scheduled_for_time', now()->format('H:i')) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                    required
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="duration_minutes">
                                    {{ __('Durata (minuti)') }}
                                </label>
                                <input
                                    id="duration_minutes"
                                    name="duration_minutes"
                                    type="number"
                                    min="10"
                                    max="240"
                                    step="5"
                                    value="{{ old('duration_minutes', 30) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="location">
                                    {{ __('Luogo (opzionale)') }}
                                </label>
                                <input
                                    id="location"
                                    name="location"
                                    type="text"
                                    value="{{ old('location') }}"
                                    placeholder="Es. Studio 1"
                                    class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                >
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="notes">
                                {{ __('Note (opzionale)') }}
                            </label>
                            <textarea
                                id="notes"
                                name="notes"
                                rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                placeholder="Annotazioni utili per la visita"
                            >{{ old('notes') }}</textarea>
                        </div>

                        <div class="flex items-center justify-end">
                            <button
                                type="submit"
                                class="inline-flex items-center rounded-md border border-transparent bg-sky-600 px-4 py-2 text-sm font-semibold uppercase tracking-wide text-white transition hover:bg-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800"
                            >
                                {{ __('Salva appuntamento') }}
                            </button>
                        </div>
                    </form>
                </div>

                <div class="rounded-lg bg-white shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                            {{ __('Prossimi appuntamenti') }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            I dieci incontri pianificati più imminenti.
                        </p>
                    </div>

                    <div class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($upcomingAppointments as $appointment)
                            <div class="flex flex-col gap-2 px-6 py-4 text-sm text-gray-700 dark:text-gray-200">
                                <div class="flex items-center justify-between gap-2">
                                    <div>
                                        <p class="font-semibold">
                                            {{ $appointment->patient->last_name }} {{ $appointment->patient->first_name }}
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $appointment->scheduled_for->translatedFormat('d M Y \· H:i') }}
                                            @if ($appointment->location)
                                                · {{ $appointment->location }}
                                            @endif
                                        </p>
                                    </div>
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $statusStyles[$appointment->status] ?? $statusStyles['scheduled'] }}">
                                        {{ ucfirst(__($appointment->status)) }}
                                    </span>
                                </div>

                                @if ($appointment->type)
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $appointment->type }}
                                    </p>
                                @endif

                                @if ($appointment->notes)
                                    <p class="text-xs italic text-gray-500 dark:text-gray-400">
                                        “{{ $appointment->notes }}”
                                    </p>
                                @endif

                                <div class="flex flex-wrap items-center gap-2 pt-1">
                                    @if ($appointment->status === 'scheduled')
                                        <form method="POST" action="{{ route('appointments.update', $appointment) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                            <button
                                                type="submit"
                                                class="inline-flex items-center rounded-md border border-transparent bg-emerald-600 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-white transition hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900"
                                            >
                                                {{ __('Completa') }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('appointments.update', $appointment) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button
                                                type="submit"
                                                class="inline-flex items-center rounded-md border border-transparent bg-rose-600 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-white transition hover:bg-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900"
                                            >
                                                {{ __('Annulla') }}
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('appointments.destroy', $appointment) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center rounded-md border border-gray-300 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-gray-600 transition hover:border-gray-400 hover:text-gray-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 dark:border-gray-700 dark:text-gray-300 dark:hover:border-gray-500 dark:hover:text-gray-100 dark:focus:ring-offset-gray-900"
                                        >
                                            {{ __('Elimina') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="px-6 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                {{ __('Non ci sono appuntamenti programmati.') }}
                            </p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 rounded-lg bg-white shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                    <div class="flex flex-col gap-2 border-b border-gray-200 px-6 py-4 text-gray-900 dark:border-gray-700 dark:text-gray-100 md:flex-row md:items-center md:justify-between">
                        <h3 class="text-lg font-semibold">
                            {{ __('Calendario appuntamenti') }}
                        </h3>
                        <div class="flex items-center gap-3 text-sm">
                            <a
                                href="{{ route('dashboard', ['month' => $previousMonth]) }}"
                                class="inline-flex items-center rounded-md border border-gray-300 px-2.5 py-1 text-gray-600 transition hover:border-gray-400 hover:text-gray-800 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 dark:border-gray-600 dark:text-gray-300 dark:hover:border-gray-400 dark:hover:text-gray-100 dark:focus:ring-offset-gray-900"
                            >
                                &larr; {{ __('Mese precedente') }}
                            </a>
                            <span class="font-semibold">
                                {{ ucfirst($calendarMonth->copy()->locale(app()->getLocale())->translatedFormat('F Y')) }}
                            </span>
                            <a
                                href="{{ route('dashboard', ['month' => $nextMonth]) }}"
                                class="inline-flex items-center rounded-md border border-gray-300 px-2.5 py-1 text-gray-600 transition hover:border-gray-400 hover:text-gray-800 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 dark:border-gray-600 dark:text-gray-300 dark:hover:border-gray-400 dark:hover:text-gray-100 dark:focus:ring-offset-gray-900"
                            >
                                {{ __('Mese successivo') }} &rarr;
                            </a>
                        </div>
                    </div>

                    <div class="px-2 pb-4">
                        <div class="grid grid-cols-7 gap-px text-center text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                            @foreach ($weekdayLabels as $label)
                                <div class="px-2 py-2">
                                    {{ $label }}
                                </div>
                            @endforeach
                        </div>

                        <div class="grid grid-cols-7 gap-px rounded-lg border border-gray-200 bg-gray-200 text-sm dark:border-gray-700 dark:bg-gray-700">
                            @foreach ($calendarWeeks as $week)
                                @foreach ($week as $day)
                                    <div class="{{ $day['isCurrentMonth'] ? 'bg-white dark:bg-gray-800' : 'bg-gray-50 text-gray-400 dark:bg-gray-900/50 dark:text-gray-500' }} flex min-h-[7.5rem] flex-col rounded-none p-2">
                                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">
                                            {{ $day['date']->day }}
                                        </span>
                                        <div class="mt-2 space-y-1 overflow-y-auto pr-1">
                                            @foreach ($day['appointments'] as $calendarAppointment)
                                                <div class="rounded-md px-2 py-1 text-xs {{ $statusStyles[$calendarAppointment->status] ?? $statusStyles['scheduled'] }}">
                                                    <p class="font-semibold">
                                                        {{ $calendarAppointment->scheduled_for->format('H:i') }} · {{ $calendarAppointment->patient->last_name }}
                                                    </p>
                                                    @if ($calendarAppointment->type)
                                                        <p class="text-[11px]">
                                                            {{ $calendarAppointment->type }}
                                                        </p>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="rounded-lg bg-white shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                            {{ __('Appuntamenti recenti') }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Ultimi incontri già registrati nelle scorse settimane.
                        </p>
                    </div>

                    <div class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($recentAppointments as $appointment)
                            <div class="px-6 py-4 text-sm text-gray-700 dark:text-gray-200">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="font-semibold">
                                            {{ $appointment->patient->last_name }} {{ $appointment->patient->first_name }}
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $appointment->scheduled_for->translatedFormat('d M Y \· H:i') }}
                                        </p>
                                    </div>
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $statusStyles[$appointment->status] ?? $statusStyles['scheduled'] }}">
                                        {{ ucfirst(__($appointment->status)) }}
                                    </span>
                                </div>

                                @if ($appointment->notes)
                                    <p class="mt-2 text-xs italic text-gray-500 dark:text-gray-400">
                                        “{{ $appointment->notes }}”
                                    </p>
                                @endif
                            </div>
                        @empty
                            <p class="px-6 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                {{ __('Non ci sono appuntamenti recenti.') }}
                            </p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
