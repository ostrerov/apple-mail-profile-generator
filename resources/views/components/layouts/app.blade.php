@props(['title' => config('app.name')])

<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title }}</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gray-50 font-sans text-gray-900 antialiased dark:bg-gray-950 dark:text-gray-100">
        <main class="mx-auto flex min-h-screen w-full max-w-md flex-col justify-center gap-8 p-6">
            {{ $slot }}
        </main>
    </body>
</html>
