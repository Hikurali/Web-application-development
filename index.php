<?php
date_default_timezone_set('Europe/Moscow');

$htmlTypeParam = '';
if (isset($_GET['html_type'])) {
    $htmlTypeParam = $_GET['html_type'];
}

$htmlType = 'TABLE';
if ($htmlTypeParam == 'DIV') {
    $htmlType = 'DIV';
}

$content = null;
if (isset($_GET['content']) && is_numeric($_GET['content'])) {
    $content = (int)$_GET['content'];
    if ($content < 2 || $content > 9) {
        $content = null;
    }
}

function makeTypeLink($type, $content)
{
    $link = '?html_type=' . $type;

    if ($content != null) {
        $link .= '&content=' . $content;
    }

    return $link;
}

function makeContentLink($number, $htmlTypeParam)
{
    $link = '?';

    if ($htmlTypeParam == 'TABLE' || $htmlTypeParam == 'DIV') {
        $link .= 'html_type=' . $htmlTypeParam;
    }

    if ($number != null) {
        if ($link != '?') {
            $link .= '&';
        }
        $link .= 'content=' . $number;
    }

    if ($link == '?') {
        return 'index.php';
    }

    return $link;
}

function outNumAsLink($x)
{
    if ($x >= 2 && $x <= 9) {
        return '<a href="?content=' . $x . '">' . $x . '</a>';
    }

    return $x;
}

function outExample($n, $i)
{
    return outNumAsLink($n) . '<span>x</span>' . outNumAsLink($i) .
        '<span>=</span>' . outNumAsLink($n * $i);
}

function outRow($n)
{
    for ($i = 2; $i <= 9; $i++) {
        echo '<div class="example">';
        echo outExample($n, $i);
        echo '</div>';
    }
}

function outTableForm($content)
{
    $class = 'multiply-table';
    if ($content != null) {
        $class .= ' single-table';
    }

    echo '<table class="' . $class . '">';
    echo '<tbody>';

    if ($content == null) {
        for ($row = 2; $row <= 9; $row++) {
            echo '<tr>';
            for ($col = 2; $col <= 9; $col++) {
                echo '<td class="example">' . outExample($col, $row) . '</td>';
            }
            echo '</tr>';
        }
    } else {
        for ($i = 2; $i <= 9; $i++) {
            echo '<tr>';
            echo '<td class="example">' . outExample($content, $i) . '</td>';
            echo '</tr>';
        }
    }

    echo '</tbody>';
    echo '</table>';
}

function outDivForm($content)
{
    if ($content == null) {
        echo '<div class="multiply-div">';
        for ($i = 2; $i <= 9; $i++) {
            echo '<div class="ttRow">';
            outRow($i);
            echo '</div>';
        }
        echo '</div>';
    } else {
        echo '<div class="multiply-div single-div">';
        echo '<div class="ttSingleRow">';
        outRow($content);
        echo '</div>';
        echo '</div>';
    }
}

function getTableName($content)
{
    if ($content == null) {
        return 'Вся таблица умножения';
    }

    return 'Таблица умножения на ' . $content;
}

function getTypeName($htmlType)
{
    if ($htmlType == 'DIV') {
        return 'Блочная верстка';
    }

    return 'Табличная верстка';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>ЛР5 - таблица умножения</title>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime('style.css'); ?>">
</head>
<body class="<?php echo strtolower($htmlType); ?>-page">
    <header>
        <h1>Лабораторная работа №5</h1>
        <nav id="main_menu">
            <a href="<?php echo makeTypeLink('TABLE', $content); ?>"<?php if (isset($_GET['html_type']) && $_GET['html_type'] == 'TABLE') echo ' class="selected"'; ?>>Табличная верстка</a>
            <a href="<?php echo makeTypeLink('DIV', $content); ?>"<?php if (isset($_GET['html_type']) && $_GET['html_type'] == 'DIV') echo ' class="selected"'; ?>>Блочная верстка</a>
        </nav>
    </header>

    <div class="page">
        <aside>
            <h2>Меню</h2>
            <nav id="product_menu">
                <a href="<?php echo makeContentLink(null, $htmlTypeParam); ?>"<?php if ($content == null) echo ' class="selected"'; ?>>Всё</a>
                <?php
                for ($i = 2; $i <= 9; $i++) {
                    echo '<a href="' . makeContentLink($i, $htmlTypeParam) . '"';
                    if ($content == $i) {
                        echo ' class="selected"';
                    }
                    echo '>' . $i . '</a>';
                }
                ?>
            </nav>
        </aside>

        <main>
            <h2><?php echo getTableName($content); ?></h2>
            <?php
            if ($htmlType == 'DIV') {
                outDivForm($content);
            } else {
                outTableForm($content);
            }
            ?>
        </main>
    </div>

    <footer>
        <?php
        echo getTypeName($htmlType) . '. ';
        echo getTableName($content) . '. ';
        echo 'Дата и время: ' . date('d.m.Y H:i:s');
        ?>
    </footer>
</body>
</html>
