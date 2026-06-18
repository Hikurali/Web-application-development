<?php
function text($value)
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function normal_number($value)
{
    $value = str_replace(',', '.', trim($value));
    return (float)$value;
}

function make_start_number()
{
    return mt_rand(0, 10000) / 100;
}

$is_result = isset($_POST['A']);
$out_text = '';
$mail_message = '';
$page_mode = 'browser';

if ($is_result) {
    $fio = text($_POST['FIO']);
    $group = text($_POST['GROUP']);
    $about = text($_POST['ABOUT']);
    $mail = text($_POST['MAIL']);
    $task = $_POST['TASK'];
    $page_mode = $_POST['VIEW'];

    $a = normal_number($_POST['A']);
    $b = normal_number($_POST['B']);
    $c = normal_number($_POST['C']);

    $answer_text = trim($_POST['result']);
    $answer_number = normal_number($answer_text);
    $answer_is_number = is_numeric(str_replace(',', '.', $answer_text));
    $task_name = '';
    $comment = '';
    $program_result = 0;

    if ($task == 'area_triangle') {
        $task_name = 'Площадь треугольника';
        if ($a > 0 && $b > 0 && $c > 0 && $a + $b > $c && $a + $c > $b && $b + $c > $a) {
            $p = ($a + $b + $c) / 2;
            $program_result = sqrt($p * ($p - $a) * ($p - $b) * ($p - $c));
        } else {
            $program_result = 0;
            $comment = 'Из этих сторон треугольник не получается, поэтому площадь равна 0.';
        }
    } else if ($task == 'perimetr') {
        $task_name = 'Периметр треугольника';
        $program_result = $a + $b + $c;
    } else if ($task == 'volume') {
        $task_name = 'Объем параллелепипеда';
        $program_result = $a * $b * $c;
    } else if ($task == 'mean') {
        $task_name = 'Среднее арифметическое';
        $program_result = ($a + $b + $c) / 3;
    } else if ($task == 'sum') {
        $task_name = 'Сумма трех чисел';
        $program_result = $a + $b + $c;
    } else {
        $task_name = 'Произведение трех чисел';
        $program_result = $a * $b * $c;
    }

    $program_result = round($program_result, 2);

    if ($answer_text == '') {
        $human_result = 'Задача самостоятельно решена не была';
        $test_result = 'Ошибка: тест не пройден';
        $test_class = 'bad';
    } else if (!$answer_is_number) {
        $human_result = text($answer_text);
        $test_result = 'Ошибка: тест не пройден';
        $test_class = 'bad';
    } else {
        $human_result = text($answer_text);

        if (abs(round($answer_number, 2) - $program_result) <= 0.01) {
            $test_result = 'Тест пройден';
            $test_class = 'good';
        } else {
            $test_result = 'Ошибка: тест не пройден';
            $test_class = 'bad';
        }
    }

    $out_text .= '<p><b>ФИО:</b> '.$fio.'</p>';
    $out_text .= '<p><b>Группа:</b> '.$group.'</p>';

    if ($about != '') {
        $out_text .= '<p><b>Немного о себе:</b><br>'.nl2br($about).'</p>';
    }

    $out_text .= '<p><b>Тип задачи:</b> '.$task_name.'</p>';
    $out_text .= '<p><b>Входные данные:</b> A = '.$a.', B = '.$b.', C = '.$c.'</p>';
    $out_text .= '<p><b>Ваш ответ:</b> '.$human_result.'</p>';
    $out_text .= '<p><b>Ответ программы:</b> '.$program_result.'</p>';

    if ($comment != '') {
        $out_text .= '<p><b>Примечание:</b> '.$comment.'</p>';
    }

    $out_text .= '<p class="'.$test_class.'"><b>'.$test_result.'</b></p>';

    if (array_key_exists('send_mail', $_POST) && $mail != '') {
        $mail_text = str_replace('</p>', "\r\n", $out_text);
        $mail_text = str_replace('<br>', "\r\n", $mail_text);
        $mail_text = strip_tags($mail_text);

        @mail(
            $mail,
            'Результат теста',
            $mail_text,
            "From: student@localhost\r\nContent-Type: text/plain; charset=utf-8\r\n"
        );

        $mail_message = 'Результаты теста были автоматически отправлены на e-mail '.$mail;
    }
}

$fio_value = '';
$group_value = '';

if (isset($_GET['FIO'])) {
    $fio_value = text($_GET['FIO']);
}

if (isset($_GET['GROUP'])) {
    $group_value = text($_GET['GROUP']);
}
?><!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Лабораторная работа 6</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?php echo $page_mode == 'print' ? 'print-page' : 'browser-page'; ?>">
<main class="page">
    <?php if ($is_result) { ?>
        <section class="result">
            <h1>Результат математического теста</h1>
            <?php echo $out_text; ?>

            <?php if ($mail_message != '') { ?>
                <p class="mail-info"><?php echo $mail_message; ?></p>
            <?php } ?>

            <?php if ($page_mode == 'browser') { ?>
                <a class="back-button" href="?FIO=<?php echo urlencode($fio); ?>&GROUP=<?php echo urlencode($group); ?>">Повторить тест</a>
            <?php } ?>
        </section>
    <?php } else { ?>
        <section class="form-block">
            <h1>Тест математических знаний</h1>

            <form method="post" action="">
                <div class="form-row">
                    <label for="fio">ФИО</label>
                    <input type="text" id="fio" name="FIO" value="<?php echo $fio_value; ?>">
                </div>

                <div class="form-row">
                    <label for="group">Номер группы</label>
                    <input type="text" id="group" name="GROUP" value="<?php echo $group_value; ?>">
                </div>

                <div class="form-row">
                    <label for="a">Значение A</label>
                    <input type="text" id="a" name="A" value="<?php echo make_start_number(); ?>">
                </div>

                <div class="form-row">
                    <label for="b">Значение B</label>
                    <input type="text" id="b" name="B" value="<?php echo make_start_number(); ?>">
                </div>

                <div class="form-row">
                    <label for="c">Значение C</label>
                    <input type="text" id="c" name="C" value="<?php echo make_start_number(); ?>">
                </div>

                <div class="form-row">
                    <label for="task">Задача</label>
                    <select id="task" name="TASK">
                        <option value="area_triangle">Площадь треугольника</option>
                        <option value="perimetr">Периметр треугольника</option>
                        <option value="volume">Объем параллелепипеда</option>
                        <option value="mean">Среднее арифметическое</option>
                        <option value="sum">Сумма трех чисел</option>
                        <option value="multi">Произведение трех чисел</option>
                    </select>
                </div>

                <div class="form-row">
                    <label for="result">Ваш ответ</label>
                    <input type="text" id="result" name="result">
                </div>

                <div class="form-row">
                    <label for="about">Немного о себе</label>
                    <textarea id="about" name="ABOUT"></textarea>
                </div>

                <div class="form-row checkbox-row">
                    <label></label>
                    <label class="check-label">
                        <input type="checkbox" id="send_mail" name="send_mail" onclick="showMail();">
                        отправить результат теста по e-mail
                    </label>
                </div>

                <div class="form-row" id="mail-block">
                    <label for="mail">Ваш e-mail</label>
                    <input type="text" id="mail" name="MAIL">
                </div>

                <div class="form-row">
                    <label for="view">Вид страницы</label>
                    <select id="view" name="VIEW">
                        <option value="browser">версия для просмотра в браузере</option>
                        <option value="print">версия для печати</option>
                    </select>
                </div>

                <div class="form-row">
                    <label></label>
                    <button type="submit">Проверить</button>
                </div>
            </form>
        </section>
    <?php } ?>
</main>

<?php if (!$is_result) { ?>
<script>
function showMail()
{
    var block = document.getElementById('mail-block');
    var check = document.getElementById('send_mail');

    if (!block || !check) {
        return;
    }

    if (check.checked) {
        block.style.display = 'flex';
    } else {
        block.style.display = 'none';
    }
}

showMail();
</script>
<?php } ?>
</body>
</html>
