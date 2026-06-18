<?php
function h($text)
{
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function arrayToText($arr)
{
    if (count($arr) == 0) {
        return '[]';
    }

    $result = array();

    for ($i = 0; $i < count($arr); $i++) {
        $result[] = h($arr[$i]);
    }

    return '[' . implode(', ', $result) . ']';
}

function arg_is_not_Num($value)
{
    return trim((string)$value) === '' || !is_numeric($value);
}

function showStep($arr, &$iteration, $comment)
{
    $iteration++;

    echo '<tr>';
    echo '<td>' . $iteration . '</td>';
    echo '<td>' . h($comment) . '</td>';
    echo '<td>' . arrayToText($arr) . '</td>';
    echo '</tr>';
}

function selectionSort($arr, &$iteration)
{
    $n = count($arr);

    for ($i = 0; $i < $n - 1; $i++) {
        $min = $i;

        for ($j = $i + 1; $j < $n; $j++) {
            if ($arr[$j] < $arr[$min]) {
                $min = $j;
            }

            if ($j == $n - 1 && $min != $i) {
                $temp = $arr[$i];
                $arr[$i] = $arr[$min];
                $arr[$min] = $temp;
            }

            showStep($arr, $iteration, 'i=' . $i . ', j=' . $j . ', min=' . $min);
        }
    }

    return $arr;
}

function bubbleSort($arr, &$iteration)
{
    $n = count($arr);

    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($arr[$j] > $arr[$j + 1]) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }

            showStep($arr, $iteration, 'i=' . $i . ', j=' . $j);
        }
    }

    return $arr;
}

function shellSort($arr, &$iteration)
{
    $n = count($arr);
    $gap = (int)ceil($n / 2);

    while ($gap >= 1) {
        for ($i = $gap; $i < $n; $i++) {
            $value = $arr[$i];
            $j = $i;

            while ($j >= $gap && $arr[$j - $gap] > $value) {
                $arr[$j] = $arr[$j - $gap];
                $j = $j - $gap;
                showStep($arr, $iteration, 'сдвиг, шаг=' . $gap);
            }

            $arr[$j] = $value;
            showStep($arr, $iteration, 'вставка, шаг=' . $gap);
        }

        if ($gap == 1) {
            break;
        }

        $gap = (int)ceil($gap / 2);
    }

    return $arr;
}

function gnomeSort($arr, &$iteration)
{
    $i = 1;
    $j = 2;

    while ($i < count($arr)) {
        if ($i == 0 || $arr[$i - 1] <= $arr[$i]) {
            $i = $j;
            $j++;
        } else {
            $temp = $arr[$i];
            $arr[$i] = $arr[$i - 1];
            $arr[$i - 1] = $temp;
            $i--;
        }

        showStep($arr, $iteration, 'позиция=' . $i);
    }

    return $arr;
}

function quickSortPart(&$arr, $left, $right, &$iteration)
{
    $l = $left;
    $r = $right;
    $point = $arr[(int)floor(($left + $right) / 2)];

    do {
        while ($arr[$l] < $point) {
            $l++;
        }

        while ($arr[$r] > $point) {
            $r--;
        }

        if ($l <= $r) {
            $temp = $arr[$l];
            $arr[$l] = $arr[$r];
            $arr[$r] = $temp;

            showStep($arr, $iteration, 'left=' . $left . ', right=' . $right . ', point=' . $point);

            $l++;
            $r--;
        }
    } while ($l <= $r);

    if ($left < $r) {
        quickSortPart($arr, $left, $r, $iteration);
    }

    if ($l < $right) {
        quickSortPart($arr, $l, $right, $iteration);
    }
}

function quickSortStart($arr, &$iteration)
{
    if (count($arr) > 1) {
        quickSortPart($arr, 0, count($arr) - 1, $iteration);
    }

    return $arr;
}

function phpSort($arr, &$iteration)
{
    sort($arr, SORT_NUMERIC);
    showStep($arr, $iteration, 'вызов sort()');

    return $arr;
}

$algorithms = array(
    '0' => 'Сортировка выбором',
    '1' => 'Пузырьковый алгоритм',
    '2' => 'Алгоритм Шелла',
    '3' => 'Алгоритм садового гнома',
    '4' => 'Быстрая сортировка',
    '5' => 'Встроенная функция PHP sort()'
);

$selectedAlgorithm = isset($_POST['algoritm']) ? $_POST['algoritm'] : '';
$algorithmName = isset($algorithms[$selectedAlgorithm]) ? $algorithms[$selectedAlgorithm] : 'Неизвестный алгоритм';
$rawArray = array();
$arr = array();
$error = '';

if ($_SERVER['REQUEST_METHOD'] != 'POST' || !isset($_POST['arrLength']) || !isset($_POST['element0'])) {
    $error = 'Массив не задан, сортировка невозможна.';
} else {
    $length = (int)$_POST['arrLength'];

    if ($length <= 0) {
        $error = 'Массив не задан, сортировка невозможна.';
    }

    for ($i = 0; $i < $length; $i++) {
        $fieldName = 'element' . $i;

        if (!isset($_POST[$fieldName])) {
            $error = 'Не передан элемент массива с номером ' . $i . '.';
            break;
        }

        $value = trim($_POST[$fieldName]);
        $rawArray[] = $value;

        if (arg_is_not_Num($value)) {
            $error = 'Элемент массива "' . h($value) . '" - не число. Сортировка не выполняется.';
            break;
        }

        $arr[] = $value + 0;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Результат сортировки</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page result_page">
        <h1><?php echo h($algorithmName); ?></h1>

        <div class="info">
            <b>Входные данные:</b> <?php echo arrayToText($rawArray); ?>
        </div>

        <?php if ($error != '') { ?>
            <div class="error">
                <b>Проверка данных:</b> <?php echo $error; ?>
            </div>
        <?php } else { ?>
            <div class="success">
                <b>Проверка данных:</b> все элементы массива являются числами.
            </div>

            <table class="steps_table">
                <tr>
                    <th>Итерация</th>
                    <th>Что произошло</th>
                    <th>Состояние массива</th>
                </tr>
                <?php
                $iteration = 0;
                $startTime = microtime(true);

                if ($selectedAlgorithm === '0') {
                    $result = selectionSort($arr, $iteration);
                } elseif ($selectedAlgorithm === '1') {
                    $result = bubbleSort($arr, $iteration);
                } elseif ($selectedAlgorithm === '2') {
                    $result = shellSort($arr, $iteration);
                } elseif ($selectedAlgorithm === '3') {
                    $result = gnomeSort($arr, $iteration);
                } elseif ($selectedAlgorithm === '4') {
                    $result = quickSortStart($arr, $iteration);
                } elseif ($selectedAlgorithm === '5') {
                    $result = phpSort($arr, $iteration);
                } else {
                    $result = $arr;
                    showStep($result, $iteration, 'алгоритм не выбран');
                }

                $workTime = microtime(true) - $startTime;
                ?>
            </table>

            <div class="success">
                Сортировка завершена, проведено <?php echo $iteration; ?> итераций.
                Сортировка заняла <?php echo number_format($workTime, 6, '.', ''); ?> секунд.
                <br>
                <b>Итоговый массив:</b> <?php echo arrayToText($result); ?>
            </div>
        <?php } ?>

        <a class="back" href="index.php">Вернуться к форме</a>
    </div>
</body>
</html>
