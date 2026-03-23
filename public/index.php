<?php

declare(strict_types=1);

$pdo = require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/functions.php';

$stmt = $pdo->query('SELECT id, title, content, created_at FROM posts ORDER BY created_at DESC');
$posts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мини-блог на PHP</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900">
    <div class="min-h-screen">
        <header class="border-b bg-white">
            <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6 lg:px-8 flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold">Мини-блог</h1>
                    <p class="text-sm text-slate-500">PHP + MySQL + PDO</p>
                </div>
                <a href="create.php" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
                    Новый пост
                </a>
            </div>
        </header>

        <main class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
            <div class="mb-6">
                <h2 class="text-xl font-semibold">Посты</h2>
                <p class="text-sm text-slate-500">Список записей, сохранённых в базе данных</p>
            </div>

            <?php if (empty($posts)): ?>
                <div class="rounded-2xl border border-dashed bg-white p-8 text-center text-slate-500">
                    Пока нет постов. Создайте первый пост.
                </div>
            <?php else: ?>
                <div class="grid gap-4">
                    <?php foreach ($posts as $post): ?>
                        <article class="rounded-2xl border bg-white p-6 shadow-sm">
                            <div class="mb-3 flex items-start justify-between gap-4">
                                <h3 class="text-lg font-semibold"><?= e($post['title']) ?></h3>
                                <span class="shrink-0 rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600">
                                    <?= e(date('d.m.Y H:i', strtotime($post['created_at']))) ?>
                                </span>
                            </div>
                            <p class="whitespace-pre-line text-slate-700"><?= e($post['content']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>