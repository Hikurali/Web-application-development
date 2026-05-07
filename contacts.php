<?php
    $page_title = "Коротаев Артём Григорьевич, Группа 241-351, Лабораторная №1";
    include 'header.php';
?>

<main>
    <h2>Раздел 1</h2>
        <p>
            <?php
            echo str_repeat("текс для набора символов 1Кб. ", 50);
            ?>
        </p>

    <h2>Раздел 2</h2>

        <table>
            <tr>
                <?php // Первая строка таблицы полностью через PHP
                echo "<th>Колонка 1</th><th>Колонка 2</th><th>Колонка 3</th>";
                ?>
            </tr>
            <tr>
                <?php // Вторая строка — только данные ячеек через PHP
                echo "<td>Данные 1</td><td>Данные 2</td><td>Данные 3</td>";
                ?>
            </tr>
        </table>

        <?php

        $sec = date('s');
        $photo1 = ($sec % 2 === 0) ? 'images/photo1.jpg' : 'images/photo2.png';
        ?>
        <img src="<?= $photo1 ?>" alt="Фото 1">

</main>

<?php include 'footer.php'; ?>