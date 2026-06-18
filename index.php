<?php
$columns = 2;

$tables = array(
    'Фамилия*Имя*Группа#Иванов*Петр*ИС-21#Сидорова*Анна*ИС-22',
    'Товар*Цена*Количество*Сумма#Хлеб*45*2*90#Молоко*80*1*80#Чай*130*1*130',
    'День*Предмет*Кабинет#Понедельник*Математика*203#Вторник*PHP*105#Среда*Английский*301',
    'Город*Страна*Население#Москва*Россия*много#Минск*Беларусь*около 2 млн',
    'Книга*Автор*Год#Мастер и Маргарита*Булгаков*1967#Преступление и наказание*Достоевский*1866',
    'Команда*Игры*Победы*Очки#Север*10*7*21#Юг*10*5*15',
    'Марка*Модель#Toyota*Camry#Lada*Vesta#BMW*X5',
    'Язык*Сложность*Где используется*Комментарий#PHP*средняя*сайты*изучаем сейчас#HTML*легкая*страницы*разметка',
    'Студент*ЛР1*ЛР2*ЛР3*ЛР4#Артем*5*4*5*5#Илья*4*4*3*4',
    'Планета*Порядок*Спутники#Меркурий*1*0#Земля*3*1#Юпитер*5*много',
    'Заголовок 1*Заголовок 2*Заголовок 3##После пустой строки*ячейка 2*ячейка 3',
    '###',
    ''
);

function getTR($data, $cols)
{
    if (trim($data) == '') {
        return '';
    }

    $arr = explode('*', $data);
    $hasCells = false;

    for ($i = 0; $i < count($arr); $i++) {
        if (trim($arr[$i]) != '') {
            $hasCells = true;
        }
    }

    if ($hasCells == false) {
        return '';
    }

    $ret = '<tr>';

    for ($i = 0; $i < $cols; $i++) {
        $cell = '';

        if ($i < count($arr)) {
            $cell = trim($arr[$i]);
        }

        $ret .= '<td>' . htmlspecialchars($cell, ENT_QUOTES, 'UTF-8') . '</td>';
    }

    return $ret . '</tr>';
}

function outTable($structure, $cols)
{
    if (trim($structure) == '') {
        echo '<p class="message">В таблице нет строк</p>';
        return;
    }

    $strings = explode('#', $structure);
    $datas = '';

    for ($i = 0; $i < count($strings); $i++) {
        $datas .= getTR($strings[$i], $cols);
    }

    if ($datas != '') {
        echo '<table>';
        echo $datas;
        echo '</table>';
    } else {
        echo '<p class="message">В таблице нет строк с ячейками</p>';
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Лабораторная работа №4</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page">
        <h1>Лабораторная работа №4</h1>
        <p class="subtitle">Пользовательские функции. Вывод таблиц.</p>

        <?php
        if ($columns <= 0) {
            echo '<p class="message">Неправильное число колонок</p>';
        } else {
            for ($i = 0; $i < count($tables); $i++) {
                echo '<div class="table-block">';
                echo '<h2>Таблица №' . ($i + 1) . '</h2>';
                outTable($tables[$i], $columns);
                echo '</div>';
            }
        }
        ?>
    </div>
</body>
</html>
