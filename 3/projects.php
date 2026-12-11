<?php
date_default_timezone_set('Europe/Moscow');
$title = 'Сизько Назар Дмитриевич, группа 251-361, лабораторная работа №3';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <a href="index.php" class="name">Назар Сизько</a>
    <nav>
        <a href="<?php $name = 'Главная'; $link = 'index.php'; $current_page = false;
            echo $link; ?>"<?php if ($current_page) echo ' class="active"'; echo '>' . $name; ?></a>
        <a href="<?php $name = 'Проекты'; $link = 'projects.php'; $current_page = true;
            echo $link; ?>"<?php if ($current_page) echo ' class="active"'; echo '>' . $name; ?></a>
        <a href="<?php $name = 'Обратная связь'; $link = 'feedback.php'; $current_page = false;
            echo $link; ?>"<?php if ($current_page) echo ' class="active"'; echo '>' . $name; ?></a>
        <a href="<?php $name = 'Вход'; $link = 'login.php'; $current_page = false;
            echo $link; ?>"<?php if ($current_page) echo ' class="active"'; echo '>' . $name; ?></a>
    </nav>
</header>

<div class="content">

    <div class="block">
        <h1>Проекты</h1>
        <p>Здесь собраны учебные и собственные проекты, на которых я осваивал бэкенд-разработку.
            Каждый из них решает небольшую, но настоящую задачу: от бота с расписанием до сервиса
            коротких ссылок.</p>
    </div>

    <div class="block">
        <h2>Что я сделал</h2>
        <table>
            <tr>
                <th>Проект</th>
                <th>Описание</th>
                <th>Стек</th>
                <th>Год</th>
            </tr>
            <tr>
                <td>Telegram-бот для расписания</td>
                <td>Бот присылает расписание пар группы, парсит его с сайта университета</td>
                <td>Python, aiogram, SQLite</td>
                <td>2025</td>
            </tr>
            <tr>
                <td>API для списка задач</td>
                <td>REST API с регистрацией, JWT-авторизацией и CRUD для задач</td>
                <td>FastAPI, PostgreSQL, SQLAlchemy</td>
                <td>2025</td>
            </tr>
            <tr>
                <td>Блог</td>
                <td>Сайт с постами, комментариями и админкой</td>
                <td>Django, PostgreSQL, Docker</td>
                <td>2026</td>
            </tr>
            <tr>
                <td>Сокращатель ссылок</td>
                <td>Сервис коротких ссылок с подсчётом переходов</td>
                <td>FastAPI, PostgreSQL, Docker</td>
                <td>2026</td>
            </tr>
        </table>
    </div>

    <div class="block">
        <h2>Чему научился на проектах</h2>
        <ul>
            <li>разбирать HTML чужого сайта и вытаскивать из него данные;</li>
            <li>делать регистрацию и вход по JWT-токену;</li>
            <li>описывать таблицы через SQLAlchemy и связывать их между собой;</li>
            <li>собирать приложение и базу данных в Docker, чтобы проект запускался на любом компьютере.</li>
        </ul>
    </div>

</div>

<footer>
    <p>Email: nazar.sizko@mail.ru | Telegram: @nazar_sizko | GitHub: github.com/nazar-sizko</p>
    <p>&copy; 2026 Назар Сизько</p>
    <p><?php echo 'Сформировано ' . date('d.m.Y в H-i:s'); ?></p>
</footer>

</body>
</html>
