<?php
include 'db.php';
include 'header.php';

$query = $mysql->prepare('INSERT INTO terms (name, definition) VALUES (?, ?)');
$query->bind_param('ss', $_POST['name'], $_POST['definition']);
$query->execute();
?>

<div class="content">
    <div class="block answer">
        <h1>Готово</h1>
        <p>Термин «<?php echo htmlspecialchars($_POST['name']); ?>» успешно добавлен в базу данных.</p>
        <a class="btn" href="terms.php">Вернуться к словарю</a>
    </div>
</div>

<?php include 'footer.php'; ?>
