<?php include 'header.php'; ?>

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
            foreach ($activities as $activity) {
                echo '<li>' . $activity . '</li>';
            }
            ?>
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

<?php include 'footer.php'; ?>
