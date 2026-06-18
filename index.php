<?php
$store = '';
$count = 0;

// Берем прошлое значение строки из адреса.
if (isset($_GET['store'])) {
    $store = $_GET['store'];
}

// Берем прошлое количество нажатий из адреса.
if (isset($_GET['count'])) {
    $count = (int)$_GET['count'];
}

// Если была нажата кнопка.
if (isset($_GET['key'])) {
    $key = $_GET['key'];
    $count = $count + 1;

    if ($key == 'reset') {
        $store = '';
    } else {
        // Добавляем только цифры, чтобы лишний текст из URL не попадал в результат.
        if ($key == '0' || $key == '1' || $key == '2' || $key == '3' || $key == '4' ||
            $key == '5' || $key == '6' || $key == '7' || $key == '8' || $key == '9') {
            $store = $store . $key;
        }
    }
}

$store_for_link = urlencode($store);
$store_for_page = htmlspecialchars($store);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Лабораторная работа 3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="main">
        <h1>Виртуальная клавиатура</h1>

        <div class="keyboard">
            <div class="row">
                <a class="btn" href="?key=1&amp;store=<?php echo $store_for_link; ?>&amp;count=<?php echo $count; ?>">1</a>
                <a class="btn" href="?key=2&amp;store=<?php echo $store_for_link; ?>&amp;count=<?php echo $count; ?>">2</a>
                <a class="btn" href="?key=3&amp;store=<?php echo $store_for_link; ?>&amp;count=<?php echo $count; ?>">3</a>
                <a class="btn" href="?key=4&amp;store=<?php echo $store_for_link; ?>&amp;count=<?php echo $count; ?>">4</a>
                <a class="btn" href="?key=5&amp;store=<?php echo $store_for_link; ?>&amp;count=<?php echo $count; ?>">5</a>
            </div>

            <div class="row">
                <a class="btn" href="?key=6&amp;store=<?php echo $store_for_link; ?>&amp;count=<?php echo $count; ?>">6</a>
                <a class="btn" href="?key=7&amp;store=<?php echo $store_for_link; ?>&amp;count=<?php echo $count; ?>">7</a>
                <a class="btn" href="?key=8&amp;store=<?php echo $store_for_link; ?>&amp;count=<?php echo $count; ?>">8</a>
                <a class="btn" href="?key=9&amp;store=<?php echo $store_for_link; ?>&amp;count=<?php echo $count; ?>">9</a>
                <a class="btn" href="?key=0&amp;store=<?php echo $store_for_link; ?>&amp;count=<?php echo $count; ?>">0</a>
            </div>

            <a class="reset" href="?key=reset&amp;store=<?php echo $store_for_link; ?>&amp;count=<?php echo $count; ?>">СБРОС</a>

            <div class="result"><?php echo $store_for_page; ?></div>
        </div>

        <footer>
            Всего нажатий: <?php echo $count; ?>
        </footer>
    </div>
</body>
</html>
