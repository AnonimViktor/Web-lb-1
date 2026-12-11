<?php include 'header.php'; ?>

<div class="content">
    <div class="block answer">
        <h1>Ответ на обращение</h1>
        <?php
        echo '<p>Здравствуйте, ' . htmlspecialchars($_POST['name']) . '</p>';
        if ($_POST['category'] == 'propose') {
            echo '<p>Спасибо за ваше предложение:</p>';
        } else {
            echo '<p>Мы рассмотрим вашу жалобу:</p>';
        }
        echo '<textarea readonly>' . htmlspecialchars($_POST['message']) . '</textarea>';

        if (isset($_FILES['attachment']) && $_FILES['attachment']['name'] != '') {
            echo '<p>Вы приложили следующий файл: ' . htmlspecialchars($_FILES['attachment']['name']) . '</p>';
        }

        echo '<a class="btn" href="feedback.php?name=' . urlencode($_POST['name'])
            . '&email=' . urlencode($_POST['email'])
            . '&source=' . urlencode($_POST['source']) . '">Заполнить снова</a>';
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>
