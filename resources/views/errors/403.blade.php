<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>403 — Доступ запрещён | MedLine</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-[#242424] px-6 text-white">

    <main class="mx-auto flex w-full max-w-lg flex-col items-center justify-center text-center">

        <div class="mb-3 text-[100px] font-bold leading-none text-zinc-600 max-sm:text-[76px]">
            403
        </div>

        <h1 class="mb-3 text-3xl font-bold max-sm:text-2xl">
            Доступ запрещён
        </h1>

        <p class="mb-8 text-sm leading-relaxed text-zinc-400">
            У вас недостаточно прав для просмотра этой страницы.
            Возможно, она доступна только администраторам клиники.
        </p>

        <a
            href="{{ url('/') }}"
            class="inline-flex items-center justify-center rounded-lg border border-zinc-600 bg-[#3a3a3a] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#4a4a4a]">
            Вернуться на главную
        </a>

    </main>

</body>

</html>