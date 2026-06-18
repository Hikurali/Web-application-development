<?php
$start_value = -4;
$encounting = 20;
$step = 2;
$min_value = -20;
$max_value = 80;
$type = 'E';

if (isset($_GET['type'])) {
    $get_type = strtoupper(trim((string) $_GET['type']));
    if (in_array($get_type, ['A', 'B', 'C', 'D', 'E'], true)) {
        $type = $get_type;
    }
}

function calcFunction($x)
{
    if ($x <= 10) {
        if ($x == 0) {
            return 'error';
        }

        return round(3 / $x + $x / 3 - 5, 3);
    }

    if ($x < 20) {
        return round(($x - 7) * ($x / 8), 3);
    }

    return round(3 * $x + 2, 3);
}

function showValue($value)
{
    if ($value === 'error') {
        return 'error';
    }

    return $value;
}

$sum = 0;
$count = 0;
$min_result = null;
$max_result = null;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Коротаев Артём Григорьевич, 241-351, Лабораторная работа 2, вариант 10</title>
    <link rel="stylesheet" href="./styles.css">
</head>
<body>
    <header>
        <img src="./polytech.png" alt="Логотип университета">
        <h1>Коротаев Артём Григорьевич, 241-351, Лабораторная работа 2, вариант 10</h1>
    </header>

    <main>
        <h2>Вариант 10</h2>
        <p class="layout-note">Сейчас выбран тип верстки <strong><?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?></strong>.</p>

        <section class="results">
            <?php if ($type === 'A') : ?>
                <div class="text-output">
            <?php elseif ($type === 'B') : ?>
                <ul class="result-list">
            <?php elseif ($type === 'C') : ?>
                <ol class="result-list">
            <?php elseif ($type === 'D') : ?>
                <div class="table-wrap">
                <table class="result-table">
                    <thead>
                        <tr>
                            <th>№</th>
                            <th>x</th>
                            <th>f(x)</th>
                        </tr>
                    </thead>
                    <tbody>
            <?php elseif ($type === 'E') : ?>
                <div class="block-wrap">
            <?php endif; ?>

            <?php
            for ($i = 0, $x = $start_value; $i < $encounting; $i++, $x += $step) {
                $value = calcFunction($x);
                $text_value = showValue($value);

                if ($value !== 'error') {
                    if ($min_result === null || $value < $min_result) {
                        $min_result = $value;
                    }
                    if ($max_result === null || $value > $max_result) {
                        $max_result = $value;
                    }

                    $sum += $value;
                    $count++;

                    if ($value >= $max_value || $value < $min_value) {
                        // если значение ушло за границы, дальше не считаем
                        $stop_loop = true;
                    } else {
                        $stop_loop = false;
                    }
                } else {
                    $stop_loop = false;
                }

                if ($type === 'A') {
                    if ($i > 0) {
                        echo '<br>';
                    }
                    echo 'f(' . $x . ')=' . $text_value;
                } elseif ($type === 'B') {
                    echo '<li>f(' . $x . ')=' . $text_value . '</li>';
                } elseif ($type === 'C') {
                    echo '<li>f(' . $x . ')=' . $text_value . '</li>';
                } elseif ($type === 'D') {
                    echo '<tr>';
                    echo '<td>' . ($i + 1) . '</td>';
                    echo '<td>' . $x . '</td>';
                    echo '<td>' . $text_value . '</td>';
                    echo '</tr>';
                } elseif ($type === 'E') {
                    echo '<div class="result-block">f(' . $x . ')=' . $text_value . '</div>';
                }

                if ($stop_loop) {
                    break;
                }
            }
            ?>

            <?php if ($type === 'A') : ?>
                </div>
            <?php elseif ($type === 'B') : ?>
                </ul>
            <?php elseif ($type === 'C') : ?>
                </ol>
            <?php elseif ($type === 'D') : ?>
                    </tbody>
                </table>
                </div>
            <?php elseif ($type === 'E') : ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="stats">
            <h3>Итоги</h3>
            <?php if ($count > 0) : ?>
                <p>Максимум: <strong><?= $max_result ?></strong></p>
                <p>Минимум: <strong><?= $min_result ?></strong></p>
                <p>Среднее: <strong><?= round($sum / $count, 3) ?></strong></p>
                <p>Сумма: <strong><?= round($sum, 3) ?></strong></p>
                <p class="layout-note">Строка <strong>error</strong> в статистику не входит.</p>
            <?php else : ?>
                <p>Не удалось посчитать числовые значения.</p>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <p>Тип верстки: <?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?></p>
    </footer>
</body>
</html>
