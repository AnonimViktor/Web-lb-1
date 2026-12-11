<?php include 'header.php'; ?>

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

<?php include 'footer.php'; ?>
