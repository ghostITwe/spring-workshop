# PHP Blog Workshop

Простой блог на PHP с возможностью создавать посты. Проект использует:

- PHP 8+  
- MySQL / MariaDB  
- Tailwind CSS для стилизации  

Фокус на чистую структуру кода и обработку форм с сохранением старых значений и ошибок.

---

## Структура проекта
├─ app/
│ ├─ functions.php # Вспомогательные функции, например e() для экранирования
├─ public/
│ ├─ create.php # Форма создания поста
│ ├─ store.php # Обработка сохранения поста
│ ├─ index.php # Главная страница со списком постов
├─ database.sql # SQL для создания таблиц
├─ README.md

---

## ⚡ Установка и запуск

1. Склонировать репозиторий:

```bash
git clone <repository-url>
cd project-root
```
2. Создать базу данных
```bash
CREATE DATABASE wsp_blog;
```

3. Создать пользователя MySQL и дать ему права
```bash
CREATE USER 'blog_user'@'localhost' IDENTIFIED BY 'your_password';
GRANT ALL PRIVILEGES ON wsp_blog.* TO 'blog_user'@'localhost';
FLUSH PRIVILEGES;
```
4. Импортировать таблицы:
```bash
mysql -u blog_user -p wsp_blog < database.sql
```

5. Настроить подключения к базе данных в app/config.php и в db.php
```bash
$pdo = new PDO('mysql:host=localhost;dbname=wsp_blog;charset=utf8', 'blog_user', 'your_password');
```

6. Запустить локальный сервер PHP
```bash
php -S localhost:8080 -t public
```