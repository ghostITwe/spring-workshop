<?php

declare(strict_types=1);

session_start();

$pdo = require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/functions.php';

$title = trim($_POST['title'] ?? null);
$content = trim($_POST['content'] ?? null);

if ($title === '' || $content === '') {
    $_SESSION['old'] = [
        'title' => $title,
        'content' => $content
    ];

    $_SESSION['errors'][] = 'Заполните оба поля';

    redirect("create.php");
}

$stmt = $pdo->prepare('INSERT INTO posts (title, content) VALUES (:title, :content)');
$stmt->execute([
    'title' => $title,
    'content' => $content,
]);

redirect('index.php');