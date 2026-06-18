<?php
session_start();

function clearString($val)
{
    $newVal = '';

    for ($i = 0; $i < strlen($val); $i++) {
        if ($val[$i] == ' ' || $val[$i] == "\t" || $val[$i] == "\n" || $val[$i] == "\r") {
            continue;
        }

        if ($val[$i] == ':') {
            $newVal .= '/';
        } else {
            $newVal .= $val[$i];
        }
    }

    return $newVal;
}

function isDigit($symbol)
{
    return $symbol == '0' || $symbol == '1' || $symbol == '2' || $symbol == '3' ||
        $symbol == '4' || $symbol == '5' || $symbol == '6' || $symbol == '7' ||
        $symbol == '8' || $symbol == '9';
}

function isOperation($symbol)
{
    return $symbol == '+' || $symbol == '-' || $symbol == '*' || $symbol == '/';
}

function isnum($x)
{
    $x = '' . $x;

    if ($x === '') {
        return false;
    }

    $start = 0;
    if ($x[0] == '-') {
        if (strlen($x) == 1) {
            return false;
        }
        $start = 1;
    }

    if ($x[$start] == '.' || $x[strlen($x) - 1] == '.') {
        return false;
    }

    if ($x[$start] == '0' && strlen($x) - $start > 1 && $x[$start + 1] != '.') {
        return false;
    }

    $pointCount = 0;

    for ($i = $start; $i < strlen($x); $i++) {
        if (!isDigit($x[$i]) && $x[$i] != '.') {
            return false;
        }

        if ($x[$i] == '.') {
            $pointCount++;
        }

        if ($pointCount > 1) {
            return false;
        }
    }

    return true;
}

function maybeNumber($x)
{
    $x = '' . $x;

    if ($x === '') {
        return false;
    }

    $start = 0;
    if ($x[0] == '-' && strlen($x) > 1) {
        $start = 1;
    }

    for ($i = $start; $i < strlen($x); $i++) {
        if (!isDigit($x[$i]) && $x[$i] != '.') {
            return false;
        }
    }

    return true;
}

function checkSymbols($val)
{
    for ($i = 0; $i < strlen($val); $i++) {
        if (!isDigit($val[$i]) && $val[$i] != '.' && !isOperation($val[$i]) &&
            $val[$i] != '(' && $val[$i] != ')') {
            return false;
        }
    }

    return true;
}

function minusIsPartOfNumber($val, $i)
{
    if ($i == 0) {
        return true;
    }

    return isOperation($val[$i - 1]);
}

function explodeOperation($val, $operation)
{
    $args = array();
    $part = '';

    for ($i = 0; $i < strlen($val); $i++) {
        if ($val[$i] == $operation) {
            if ($operation == '-' && minusIsPartOfNumber($val, $i)) {
                $part .= $val[$i];
            } else {
                $args[] = $part;
                $part = '';
            }
        } else {
            $part .= $val[$i];
        }
    }

    $args[] = $part;
    return $args;
}

function calculate($val)
{
    if ($val === '') {
        return 'Выражение не задано!';
    }

    if (isnum($val)) {
        return $val + 0;
    }

    $args = explodeOperation($val, '+');
    if (count($args) > 1) {
        $sum = 0;

        for ($i = 0; $i < count($args); $i++) {
            $arg = calculate($args[$i]);

            if (!isnum($arg)) {
                return $arg;
            }

            $sum += $arg;
        }

        return $sum;
    }

    $args = explodeOperation($val, '-');
    if (count($args) > 1) {
        $res = calculate($args[0]);

        if (!isnum($res)) {
            return $res;
        }

        for ($i = 1; $i < count($args); $i++) {
            $arg = calculate($args[$i]);

            if (!isnum($arg)) {
                return $arg;
            }

            $res -= $arg;
        }

        return $res;
    }

    $args = explodeOperation($val, '*');
    if (count($args) > 1) {
        $res = 1;

        for ($i = 0; $i < count($args); $i++) {
            $arg = calculate($args[$i]);

            if (!isnum($arg)) {
                return $arg;
            }

            $res *= $arg;
        }

        return $res;
    }

    $args = explodeOperation($val, '/');
    if (count($args) > 1) {
        $res = calculate($args[0]);

        if (!isnum($res)) {
            return $res;
        }

        for ($i = 1; $i < count($args); $i++) {
            $arg = calculate($args[$i]);

            if (!isnum($arg)) {
                return $arg;
            }

            if ($arg == 0) {
                return 'Делить на ноль нельзя!';
            }

            $res /= $arg;
        }

        return $res;
    }

    if (maybeNumber($val)) {
        return 'Неправильная форма числа!';
    }

    return 'Недопустимые символы в выражении!';
}

function SqValidator($val)
{
    $open = 0;

    for ($i = 0; $i < strlen($val); $i++) {
        if ($val[$i] == '(') {
            if ($i > 0 && !isOperation($val[$i - 1]) && $val[$i - 1] != '(') {
                return false;
            }

            $open++;
        } elseif ($val[$i] == ')') {
            if ($i < strlen($val) - 1 && !isOperation($val[$i + 1]) && $val[$i + 1] != ')') {
                return false;
            }

            $open--;

            if ($open < 0) {
                return false;
            }
        }
    }

    if ($open != 0) {
        return false;
    }

    return true;
}

function calculateSq($val)
{
    if (!checkSymbols($val)) {
        return 'Недопустимые символы в выражении!';
    }

    if (!SqValidator($val)) {
        return 'Неправильная расстановка скобок!';
    }

    $start = strpos($val, '(');

    if ($start === false) {
        return calculate($val);
    }

    $end = $start + 1;
    $open = 1;

    while ($open && $end < strlen($val)) {
        if ($val[$end] == '(') {
            $open++;
        }

        if ($val[$end] == ')') {
            $open--;
        }

        $end++;
    }

    $left = substr($val, 0, $start);
    $middle = calculateSq(substr($val, $start + 1, $end - $start - 2));
    $right = substr($val, $end);

    if (!isnum($middle)) {
        return $middle;
    }

    return calculateSq($left . $middle . $right);
}

if (!isset($_SESSION['history'])) {
    $_SESSION['history'] = array();
    $_SESSION['iteration'] = 0;
}

$_SESSION['iteration']++;

$res = '';
$userVal = '';
$currentVal = '';
$needSave = false;
$wasPost = false;

if (isset($_POST['val']) && isset($_POST['iteration'])) {
    if ($_POST['iteration'] + 1 == $_SESSION['iteration']) {
        $wasPost = true;
        $userVal = $_POST['val'];
        $currentVal = clearString($_POST['val']);
        $res = calculateSq($currentVal);
        $needSave = true;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>ЛР10. Калькулятор</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body>
    <div class="page">
        <header class="header">
            <p class="lab">Лабораторная работа №10</p>
            <h1>Калькулятор выражений</h1>
        </header>

        <main class="main">
            <?php if ($wasPost) { ?>
                <?php if (isnum($res)) { ?>
                    <div class="message good">
                        Значение выражения:
                        <strong><?php echo htmlspecialchars($res); ?></strong>
                    </div>
                <?php } else { ?>
                    <div class="message bad">
                        Ошибка вычисления:
                        <strong><?php echo htmlspecialchars($res); ?></strong>
                    </div>
                <?php } ?>
            <?php } ?>

            <form class="calc-form" action="index.php" method="post">
                <label for="val">Введите выражение</label>
                <input
                    type="text"
                    name="val"
                    id="val"
                    value="<?php echo htmlspecialchars($userVal); ?>"
                    placeholder="Например: (2+3)*4/2"
                >
                <input type="hidden" name="iteration" value="<?php echo $_SESSION['iteration']; ?>">
                <button type="submit">Вычислить</button>
            </form>
        </main>

        <footer class="footer">
            <h2>История вычислений</h2>

            <?php if (count($_SESSION['history']) == 0) { ?>
                <p class="empty">История пока пустая.</p>
            <?php } else { ?>
                <ul class="history">
                    <?php for ($i = 0; $i < count($_SESSION['history']); $i++) { ?>
                        <li><?php echo htmlspecialchars($_SESSION['history'][$i]); ?></li>
                    <?php } ?>
                </ul>
            <?php } ?>
        </footer>
    </div>
</body>
</html>
<?php
if ($needSave) {
    if ($userVal === '') {
        $historyVal = 'пустая строка';
    } else {
        $historyVal = $userVal;
    }

    $_SESSION['history'][] = $historyVal . ' = ' . $res;
}
?>
