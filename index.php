<?php
define('IN_APP', true);

$pages = array('viewer', 'add', 'edit', 'delete');

if (!isset($_GET['p']) || !in_array($_GET['p'], $pages)) {
    $_GET['p'] = 'viewer';
}

$page = $_GET['p'];

require_once 'menu.php';
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Записная книжка</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrapper">
    <h1>Записная книжка</h1>

    <?php echo getMenu(); ?>

    <div class="content">
        <?php
        if ($page == 'viewer') {
            require_once 'viewer.php';

            $sort = isset($_GET['sort']) ? $_GET['sort'] : 'byid';
            $pg = isset($_GET['pg']) ? (int)$_GET['pg'] : 0;

            echo getFriendsList($sort, $pg);
        } elseif ($page == 'add') {
            include 'add.php';
        } elseif ($page == 'edit') {
            include 'edit.php';
        } elseif ($page == 'delete') {
            include 'delete.php';
        }
        ?>
    </div>
</div>
</body>
</html>
