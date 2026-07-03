<x-layouts.app :title="$server->label">
    <div class="flex flex-col gap-2 text-center">
        <h1 class="text-2xl font-semibold">{{ $server->label }}</h1>
        <p class="text-gray-500 dark:text-gray-400">Заполните данные — профиль скачается автоматически</p>
    </div>

    <form method="POST" action="{{ route('profiles.store', $server->key) }}" class="flex flex-col gap-4">
        @csrf

        <x-text-input name="first_name" label="Имя" required autofocus />

        <x-text-input name="last_name" label="Фамилия" required />

        <x-text-input
            name="login"
            label="Логин"
            :hint="'Можно с доменом или без — например, ivanov или ivanov@'.$server->emailDomain"
            required
        />

        <x-text-input name="password" label="Пароль" type="password" autocomplete="off" required />

        <button
            type="submit"
            class="rounded-xl bg-blue-600 px-6 py-3 text-lg font-medium text-white transition hover:bg-blue-500 active:bg-blue-700"
        >
            Скачать профиль
        </button>
    </form>

    <a
        href="{{ route('home') }}"
        class="text-center text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
    >← Назад к выбору сервера</a>
</x-layouts.app>
