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
        <a href="<?php $name = 'Проекты'; $link = 'projects.php'; $current_page = false;
            echo $link; ?>"<?php if ($current_page) echo ' class="active"'; echo '>' . $name; ?></a>
        <a href="<?php $name = 'Обратная связь'; $link = 'feedback.php'; $current_page = true;
            echo $link; ?>"<?php if ($current_page) echo ' class="active"'; echo '>' . $name; ?></a>
        <a href="<?php $name = 'Вход'; $link = 'login.php'; $current_page = false;
            echo $link; ?>"<?php if ($current_page) echo ' class="active"'; echo '>' . $name; ?></a>
    </nav>
</header>

<div class="content">

    <div class="block">
        <h1>Обратная связь</h1>
        <p class="form-intro">Есть вопрос по проектам, замечание или идея? Заполните форму —
            отвечу на указанную почту.</p>
        <h2>О чём можно написать</h2>
        <ul>
            <li>вопрос по коду или устройству одного из проектов;</li>
            <li>предложение стажировки или совместного проекта;</li>
            <li>ошибка или неудобство на этом сайте.</li>
        </ul>
    </div>

    <div class="block">
        <h2>Форма обращения</h2>

        <form class="feedback-form" action="https://httpbin.org/post" method="post" enctype="multipart/form-data">

            <div class="field">
                <label for="fio">ФИО</label>
                <input type="text" id="fio" name="fio" placeholder="Иванов Иван Иванович" required>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="ivanov@mail.ru" required>
            </div>

            <fieldset class="field field-wide">
                <legend>Откуда вы узнали обо мне?</legend>
                <div class="chips">
                    <label class="chip">
                        <input type="radio" name="source" value="search" required>
                        <span>Поиск в интернете</span>
                    </label>
                    <label class="chip">
                        <input type="radio" name="source" value="social">
                        <span>Социальные сети</span>
                    </label>
                    <label class="chip">
                        <input type="radio" name="source" value="github">
                        <span>GitHub</span>
                    </label>
                    <label class="chip">
                        <input type="radio" name="source" value="friends">
                        <span>От знакомых</span>
                    </label>
                    <label class="chip">
                        <input type="radio" name="source" value="other">
                        <span>Другое</span>
                    </label>
                </div>
            </fieldset>

            <div class="field field-wide">
                <label for="type">Тип обращения</label>
                <select id="type" name="type" required>
                    <option value="" disabled selected>Выберите тип обращения</option>
                    <option value="complaint">Жалоба</option>
                    <option value="suggestion">Предложение</option>
                </select>
            </div>

            <div class="field field-wide">
                <label for="message">Текст сообщения</label>
                <textarea id="message" name="message" rows="7" placeholder="Опишите ваш вопрос или предложение" required></textarea>
            </div>

            <div class="field field-wide">
                <label for="attachment">Вложения</label>
                <input type="file" id="attachment" name="attachment">
            </div>

            <label class="checkbox field-wide">
                <input type="checkbox" name="consent" value="yes" required>
                <span>Даю согласие на обработку персональных данных</span>
            </label>

            <div class="field-wide">
                <button type="submit">Отправить</button>
            </div>

        </form>
    </div>

</div>

<footer>
    <p>Email: nazar.sizko@mail.ru | Telegram: @nazar_sizko | GitHub: github.com/nazar-sizko</p>
    <p>&copy; 2026 Назар Сизько</p>
    <p><?php echo 'Сформировано ' . date('d.m.Y в H-i:s'); ?></p>
</footer>

</body>
</html>
