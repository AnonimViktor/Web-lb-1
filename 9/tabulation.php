<?php
require __DIR__ . '/tabulation-functions.php';

$student = 'Сизько Назар Дмитриевич';
$group = '251-361';
$variant = 10;
$layout = 'D';
$loop = 'for';

$layouts = [
    'A' => 'Строки',
    'B' => 'Маркированный список',
    'C' => 'Нумерованный список',
    'D' => 'Таблица',
    'E' => 'Блоки',
];
$loops = ['for' => 'for', 'while' => 'while', 'do-while' => 'do…while'];

if (is_string($_GET['layout'] ?? null) && isset($layouts[$_GET['layout']])) {
    $layout = $_GET['layout'];
}
if (is_string($_GET['loop'] ?? null) && isset($loops[$_GET['loop']])) {
    $loop = $_GET['loop'];
}

$labTitle = 'Лабораторная работа №9';
$title = $student . ' · ' . $group . ' · ' . $labTitle . ' · вариант ' . $variant;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="styles.css?v=<?= filemtime(__DIR__ . '/styles.css') ?>">
</head>
<body>
    <header>
        <div class="lab-identity">
            <img class="university-logo" src="img/mospolytech.jpg" alt="Московский Политех" width="1024" height="268">
            <div class="lab-work">
                <p class="lab-name"><?= $labTitle ?></p>
                <p class="lab-caption">Вариант <?= $variant ?></p>
            </div>
            <div class="lab-author">
                <p class="lab-name"><?= $student ?></p>
                <p class="lab-caption">Группа <?= $group ?></p>
            </div>
        </div>
    </header>
    <main class="content lab-main">
        <?php
        $start = -2.0;
        $count = 30;
        $step = 1.0;
        $minValue = -5000.0;
        $maxValue = 5000.0;

        $result = tabulate($start, $count, $step, $minValue, $maxValue, $loop);
        $rows = $result['rows'];
        $values = $result['values'];
        $sum = array_sum($values);
        $statistics = [
            'Минимум' => $values ? min($values) : null,
            'Максимум' => $values ? max($values) : null,
            'Сумма' => $sum,
            'Среднее' => $values ? $sum / count($values) : null,
        ];
        ?>
        <h1>Табулирование функции</h1>
        <p>Начало: <?= $start ?>. Шаг: <?= $step ?>. Число строк: до <?= $count ?>. Пределы f(x): [<?= $minValue ?>, <?= $maxValue ?>).</p>
        <form class="block lab-settings" method="get">
            <label>
                Тип вёрстки
                <select name="layout">
                    <?php foreach ($layouts as $key => $label): ?>
                        <option value="<?= $key ?>"<?= $key === $layout ? ' selected' : '' ?>><?= $key ?> — <?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                Цикл
                <select name="loop">
                    <?php foreach ($loops as $key => $label): ?>
                        <option value="<?= $key ?>"<?= $key === $loop ? ' selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="submit">Вычислить</button>
        </form>

        <section class="block" aria-labelledby="statistics-heading">
            <h2 id="statistics-heading">Статистика</h2>
            <dl class="lab-stats">
                <?php foreach ($statistics as $label => $value): ?>
                    <div><dt><?= $label ?></dt><dd><?= $value === null ? '—' : formatValue($value) ?></dd></div>
                <?php endforeach; ?>
            </dl>
            <?php if ($result['stoppedAtLimit']): ?>
                <p>Расчёт остановлен на границе допустимых значений.</p>
            <?php endif; ?>
        </section>

        <section class="block" aria-labelledby="rows-heading">
            <h2 id="rows-heading">Результаты</h2>
            <?php
            switch ($layout) {
                case 'A':
                    echo implode("<br>\n", array_map('formatEquation', $rows));
                    break;
                case 'B':
                case 'C':
                    $tag = $layout === 'B' ? 'ul' : 'ol';
                    echo '<' . $tag . '>';
                    foreach ($rows as $row) {
                        echo '<li>' . formatEquation($row) . '</li>';
                    }
                    echo '</' . $tag . '>';
                    break;
                case 'D':
                    echo '<table class="lab-values"><thead><tr>';
                    echo '<th scope="col">№</th><th scope="col">x</th><th scope="col">f(x)</th>';
                    echo '</tr></thead><tbody>';
                    foreach ($rows as $index => $row) {
                        echo '<tr><td>' . ($index + 1) . '</td>';
                        echo '<td>' . $row['argument'] . '</td>';
                        echo '<td>' . formatValue($row['value']) . '</td></tr>';
                    }
                    echo '</tbody></table>';
                    break;
                case 'E':
                    echo '<div class="lab-blocks">';
                    foreach ($rows as $row) {
                        echo '<div>' . formatEquation($row) . '</div>';
                    }
                    echo '</div>';
                    break;
            }
            ?>
        </section>
    </main>
    <footer>
        <p>Тип вёрстки <?= $layout ?> — <?= $layouts[$layout] ?></p>
    </footer>
</body>
</html>
