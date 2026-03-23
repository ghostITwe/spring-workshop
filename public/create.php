<?php

declare(strict_types=1);

require __DIR__ . '/../app/functions.php';
session_start();

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors'], $_SESSION['old']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Создать пост</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900">
    <div class="min-h-screen">
        <header class="border-b bg-white">
            <div class="mx-auto max-w-3xl px-4 py-6 sm:px-6 lg:px-8 flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold">Создать пост</h1>
                    <p class="text-sm text-slate-500">Заполните форму и отправьте данные</p>
                </div>
                <a href="index.php" class="rounded-xl border px-4 py-2 text-sm font-medium hover:bg-slate-100">
                    Назад
                </a>
            </div>
        </header>

        <main class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
            <div class="rounded-2xl border bg-white p-6 shadow-sm">
                <?php if ($errors): ?>
                    <?php foreach($errors as $error): ?>
                        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            <?= e($error) ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <form action="store.php" method="POST" class="space-y-5">
                    <div>
                        <label for="title" class="mb-2 block text-sm font-medium">Заголовок</label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="<?= e((string) ($old['title'] ?? '')) ?>"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none ring-0 transition focus:border-slate-900"
                            placeholder="Введите заголовок"
                        >
                    </div>

                    <div>
                        <label for="content" class="mb-2 block text-sm font-medium">Текст поста</label>
                        <textarea
                            id="content"
                            name="content"
                            rows="8"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none ring-0 transition focus:border-slate-900"
                            placeholder="Введите содержимое поста"
                        ><?= e((string) ($old['content'] ?? '')) ?></textarea>
                    </div>

                    <div class="flex items-center gap-3">
                        <button
                            type="submit"
                            class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-medium text-white hover:bg-slate-700"
                        >
                            Сохранить
                        </button>
                        <a href="index.php" class="rounded-xl border px-5 py-3 text-sm font-medium hover:bg-slate-100">
                            Отмена
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>