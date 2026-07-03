<x-layouts.app title="Генератор почтовых профилей">
    <div class="flex flex-col gap-2 text-center">
        <h1 class="text-2xl font-semibold">Генератор почтовых профилей</h1>
        <p class="text-gray-500 dark:text-gray-400">Выберите почтовый сервер</p>
    </div>

    <div class="flex flex-col gap-3">
        @forelse ($servers as $server)
            <a
                href="{{ route('profiles.create', $server->key) }}"
                class="rounded-xl border border-gray-200 bg-white px-6 py-4 text-center text-lg font-medium shadow-xs transition hover:border-blue-400 hover:bg-blue-50 dark:border-gray-800 dark:bg-gray-900 dark:hover:border-blue-600 dark:hover:bg-gray-800"
            >
                {{ $server->label }}
            </a>
        @empty
            <p class="text-center text-gray-500 dark:text-gray-400">Почтовые серверы не настроены.</p>
        @endforelse
    </div>
</x-layouts.app>
