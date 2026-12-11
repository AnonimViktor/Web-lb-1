<?php
include 'header.php';

$name = '';
$email = '';
$source = '';
if (isset($_GET['name'])) {
    $name = $_GET['name'];
    $email = $_GET['email'];
    $source = $_GET['source'];
}
?>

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

        <form class="lab-form" action="home.php" method="post" enctype="multipart/form-data">
            <label for="name">ФИО</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>

            <label for="email">Ваш e-mail</label>
            <input type="email" id="email" name="email" placeholder="ivanov@mail.ru" value="<?php echo htmlspecialchars($email); ?>" required>

            <label for="category">Тема обращения</label>
            <select id="category" name="category">
                <option value="propose">Предложение</option>
                <option value="complaint">Жалоба</option>
            </select>

            <label for="message">Сообщение</label>
            <textarea id="message" name="message" rows="6" required></textarea>

            <span class="form-label">Откуда узнали обо мне</span>
            <div class="radios">
                <label><input type="radio" name="source" value="ads" <?php if ($source == 'ads') echo 'checked'; ?> required> Реклама из интернета</label>
                <label><input type="radio" name="source" value="friends" <?php if ($source == 'friends') echo 'checked'; ?>> Рассказали друзья</label>
            </div>

            <label for="attachment">Файл</label>
            <input type="file" id="attachment" name="attachment">

            <span></span>
            <label class="checkbox"><input type="checkbox" name="consent" value="yes" required> Даю согласие на обработку данных</label>

            <span></span>
            <button type="submit">Отправить</button>
        </form>
    </div>

</div>

<?php include 'footer.php'; ?>
