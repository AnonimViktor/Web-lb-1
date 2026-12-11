<?php
date_default_timezone_set('Europe/Moscow');
$title = 'Сизько Назар Дмитриевич, группа 251-361, лабораторная работа №7';
$page = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <?php if ($page === 'calculator.php') { ?>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="static/styles.css">
        <script src="static/main.js?v=<?php echo filemtime(__DIR__ . '/static/main.js'); ?>" defer></script>
    <?php } ?>
</head>
<body>

<header>
    <a href="index.php" class="name">Назар Сизько</a>
    <nav>
        <a href="<?php $name = 'Главная'; $link = 'index.php'; $current_page = $page == $link;
            echo $link; ?>"<?php if ($current_page) echo ' class="active"'; echo '>' . $name; ?></a>
        <a href="<?php $name = 'Проекты'; $link = 'projects.php'; $current_page = $page == $link;
            echo $link; ?>"<?php if ($current_page) echo ' class="active"'; echo '>' . $name; ?></a>
        <a href="<?php $name = 'Словарь'; $link = 'terms.php'; $current_page = $page == $link;
            echo $link; ?>"<?php if ($current_page) echo ' class="active"'; echo '>' . $name; ?></a>
        <a href="<?php $name = 'Лаба 6'; $link = 'javascript.php'; $current_page = $page == $link;
            echo $link; ?>"<?php if ($current_page) echo ' class="active"'; echo '>' . $name; ?></a>
        <a href="<?php $name = 'Калькулятор'; $link = 'calculator.php'; $current_page = $page == $link;
            echo $link; ?>"<?php if ($current_page) echo ' class="active"'; echo '>' . $name; ?></a>
        <a href="<?php $name = 'Обратная связь'; $link = 'feedback.php'; $current_page = $page == $link;
            echo $link; ?>"<?php if ($current_page) echo ' class="active"'; echo '>' . $name; ?></a>
        <a href="<?php $name = 'Вход'; $link = 'login.php'; $current_page = $page == $link;
            echo $link; ?>"<?php if ($current_page) echo ' class="active"'; echo '>' . $name; ?></a>
    </nav>
</header>
