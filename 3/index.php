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
            <a href="<?php $name = 'Главная'; $link = 'index.php'; $current_page = true;
                echo $link; ?>"<?php if ($current_page) echo ' class="active"'; echo '>' . $name; ?></a>
            <a href="<?php $name = 'Проекты'; $link = 'projects.php'; $current_page = false;
                echo $link; ?>"<?php if ($current_page) echo ' class="active"'; echo '>' . $name; ?></a>
            <a href="<?php $name = 'Обратная связь'; $link = 'feedback.php'; $current_page = false;
                echo $link; ?>"<?php if ($current_page) echo ' class="active"'; echo '>' . $name; ?></a>
            <a href="<?php $name = 'Вход'; $link = 'login.php'; $current_page = false;
                echo $link; ?>"<?php if ($current_page) echo ' class="active"'; echo '>' . $name; ?></a>
        </nav>
    </header>

    <div class="content">

        <div class="block" id="about">
            <?php
            if (date('s') % 2 === 0)
                $photo = 'img/me.jpg';
            else
                $photo = 'img/me-bw.jpg';
            echo '<img src="' . $photo . '" alt="Фото" class="photo">';
            ?>
            <div class="about-text">
                <h1>Назар Сизько</h1>
                <p class="position">Python backend-разработчик</p>
                <p>Студент 2 курса, направление «Прикладная информатика». Занимаюсь бэкендом
                    на Python около двух лет: пишу REST API, работаю с базами данных, разворачиваю
                    проекты в Docker.</p>
            </div>
        </div>

        <div class="block">
            <h2>Чем занимаюсь</h2>
            <p>Мне интересна серверная часть веб-приложений: то, что происходит после того, как
                пользователь нажал кнопку на сайте. Основная работа выглядит так:</p>
            <ul>
                <?php
                $activities = [
                    'пишу REST API на FastAPI и Django;',
                    'проектирую таблицы и запросы в PostgreSQL;',
                    'упаковываю проекты в Docker, чтобы они запускались одной командой;',
                    'веду историю изменений в Git и работаю в Linux.',
                ];
                
                




                   
            </ul>
        </div>

        <div class="block">
            <h2>Технологии</h2>
            <ul class="icons">
                <?php
                $skills = ['Python', 'Django', 'FastAPI', 'PostgreSQL', 'Docker', 'Git', 'Linux'];
                foreach ($skills as $skill) {
                    echo '<li class="icon"><img src="img/' . strtolower($skill) . '.svg" alt="' . $skill . '"><p>' . $skill . '</p></li>';
                }
                ?>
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
