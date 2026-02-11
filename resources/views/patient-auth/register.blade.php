<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ __('Registrazione portale pazienti') }}</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            {{ __('Per registrarti devi essere presente nell’anagrafica del centro. Inserisci gli stessi Nome e Cognome comunicati al medico.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('patient.register') }}" class="space-y-4">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="first_name" :value="__('Nome')" />
                <x-text-input
                    id="first_name"
                    class="block mt-1 w-full"
                    type="text"
                    name="first_name"
                    :value="old('first_name')"
                    required
                    autofocus
                    autocomplete="given-name"
                />
                <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="last_name" :value="__('Cognome')" />
                <x-text-input
                    id="last_name"
                    class="block mt-1 w-full"
                    type="text"
                    name="last_name"
                    :value="old('last_name')"
                    required
                    autocomplete="family-name"
                />
                <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
            </div>
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="email"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input
                    id="password"
                    class="block mt-1 w-full"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password_confirmation" :value="__('Conferma password')" />
                <x-text-input
                    id="password_confirmation"
                    class="block mt-1 w-full"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                />
            </div>
        </div>

        <div class="flex items-center justify-between pt-4">
            <a
                href="{{ route('patient.login') }}"
                class="text-sm text-sky-600 hover:text-sky-500 dark:text-sky-400 dark:hover:text-sky-300"
            >
                {{ __('Già registrato? Accedi') }}
            </a>

            <x-primary-button>
                {{ __('Crea account') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>

