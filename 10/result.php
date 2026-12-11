<?php
header('Content-Type: text/html; charset=UTF-8');

$text = $_POST['data'] ?? '';
$status = '';

if (!is_string($text) || $text === '') {
    $status = 'Нет текста для анализа';
} elseif (!mb_check_encoding($text, 'UTF-8')) {
    $status = 'Текст должен быть в кодировке UTF-8';
} else {
    $text = str_replace(["\r\n", "\r"], "\n", $text);
    $lowerText = mb_strtolower($text, 'UTF-8');
    $characters = array_count_values(mb_str_split($lowerText, 1, 'UTF-8'));

    $wordCount = preg_match_all('/\p{L}[\p{L}\p{M}]*/u', $lowerText, $matches);
    $words = array_count_values($matches[0]);
    uksort($words, function ($left, $right) {
        return strcmp(
            str_replace('ё', "е\u{10FFFF}", $left),
            str_replace('ё', "е\u{10FFFF}", $right)
        );
    });

    $statistics = [
        'Символы (с пробелами)' => mb_strlen($text, 'UTF-8'),
        'Буквы' => preg_match_all('/\p{L}/u', $text),
        'Строчные буквы' => preg_match_all('/\p{Ll}/u', $text),
        'Заглавные буквы' => preg_match_all('/\p{Lu}/u', $text),
        'Знаки препинания' => preg_match_all('/\p{P}/u', $text),
        'Цифры' => preg_match_all('/\p{Nd}/u', $text),
        'Слова' => $wordCount,
    ];

    $characterNames = [
        ' ' => 'Пробел',
        "\n" => 'Перенос строки',
        "\t" => 'Табуляция',
        "\u{00A0}" => 'Неразрывный пробел',
    ];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Результат анализа</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="page-header">
        <div class="container">Лабораторная работа №10</div>
    </header>
    <main class="container">
        <div class="result-heading">
            <h1>Результат анализа</h1>
            <a class="button" href="index.html">Другой анализ</a>
        </div>

        <?php if ($status !== ''): ?>
            <p class="panel"><?= $status ?></p>
        <?php else: ?>
            <section class="panel">
                <h2>Исходный текст</h2>
                <p class="source-text"><?= htmlspecialchars($text) ?></p>
            </section>

            <section class="panel">
                <h2>Статистика</h2>
                <table>
                    <thead>
                        <tr><th scope="col">Показатель</th><th scope="col">Количество</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($statistics as $label => $count): ?>
                            <tr><th scope="row"><?= $label ?></th><td><?= $count ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>

            <div class="frequency-tables">
                <section class="panel">
                    <h2>Частота символов</h2>
                    <table>
                        <thead>
                            <tr><th scope="col">Символ</th><th scope="col">Количество</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($characters as $character => $count): ?>
                                <tr><th scope="row"><?= htmlspecialchars($characterNames[$character] ?? $character) ?></th><td><?= $count ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </section>

                <section class="panel">
                    <h2>Частота слов</h2>
                    <?php if ($words): ?>
                        <table>
                            <thead>
                                <tr><th scope="col">Слово</th><th scope="col">Количество</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($words as $word => $count): ?>
                                    <tr><th scope="row"><?= htmlspecialchars($word) ?></th><td><?= $count ?></td></tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p>В тексте нет слов.</p>
                    <?php endif; ?>
                </section>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
