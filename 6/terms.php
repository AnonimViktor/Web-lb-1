<?php
include 'db.php';
include 'header.php';
$result = mysqli_query($mysql, 'SELECT * FROM terms ORDER BY id');
$images = mysqli_query($mysql, 'SELECT * FROM terms WHERE img IS NOT NULL ORDER BY id');
?>

<div class="content">

    <div class="block">
        <h1>Словарь веб-разработчика</h1>
        <p>Термины, которые встречались в моих проектах и лабораторных работах. Таблица и картинки
            загружаются из базы данных MySQL.</p>
        <table class="terms">
            <tr>
                <th>Термин</th>
                <th>Определение</th>
            </tr>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['definition']); ?></td>
                </tr>
                <?php
            }
            ?>
        </table>
    </div>

    <div class="block">
        <h2>Картинки</h2>
        <div class="gallery">
            <?php
            while ($row = mysqli_fetch_assoc($images)) {
                ?>
                <img title="<?php echo htmlspecialchars($row['name']); ?>" src="img/<?php echo htmlspecialchars($row['img']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                <?php
            }
            ?>
        </div>
    </div>

    <div class="block">
        <h2>Добавить термин</h2>
        <form class="lab-form" action="add.php" method="post">
            <label for="term">Термин</label>
            <input type="text" id="term" name="name" maxlength="100" required>

            <label for="definition">Определение</label>
            <textarea id="definition" name="definition" rows="4" required></textarea>

            <span></span>
            <button type="submit">Добавить</button>
        </form>
    </div>

</div>

<?php include 'footer.php'; ?>
