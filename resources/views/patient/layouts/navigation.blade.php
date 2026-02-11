<nav class="border-b border-slate-200 bg-white/95 backdrop-blur dark:border-gray-800 dark:bg-gray-900/95">
    <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
        <div>
            <a href="{{ route('patient.dashboard') }}" class="text-lg font-semibold text-sky-700 transition hover:text-sky-600 dark:text-sky-300 dark:hover:text-sky-200">
                {{ __('DASHBOARD') }}
            </a>
            <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Portale Pazienti') }}</p>
        </div>

        <div class="flex items-center gap-6 text-sm">
            <span class="hidden text-gray-600 dark:text-gray-300 sm:inline-flex">
                {{ __('Ciao, :name', ['name' => auth('patient')->user()?->first_name]) }}
            </span>
            <form method="POST" action="{{ route('patient.logout') }}" class="m-0">
                @csrf
                <button
                    type="submit"
                    class="inline-flex items-center rounded-md border border-transparent bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900"
                >
                    {{ __('Esci') }}
                </button>
            </form>
        </div>
    </div>
</nav>
