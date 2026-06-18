<?php
if (!defined('IN_APP')) {
    header('Location: index.php');
    exit;
}

require_once 'db.php';

$mysqli = db_connect();

if (!$mysqli) {
    echo '<p class="message error">Ошибка подключения к БД: ' . e(mysqli_connect_error()) . '</p>';
    return;
}

$message = '';

function first_letter($text)
{
    if (function_exists('mb_substr')) {
        return mb_substr($text, 0, 1, 'UTF-8');
    }

    return substr($text, 0, 1);
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $res = mysqli_query($mysqli, 'SELECT family FROM friends WHERE id=' . $id . ' LIMIT 1');
    $row = mysqli_fetch_assoc($res);

    if ($row) {
        $family = $row['family'];

        if (mysqli_query($mysqli, 'DELETE FROM friends WHERE id=' . $id . ' LIMIT 1')) {
            $message = '<p class="message success">Запись с фамилией ' . e($family) . ' удалена</p>';
        } else {
            $message = '<p class="message error">Ошибка: запись не удалена</p>';
        }
    }
}
?>

<h2>Удаление записи</h2>
<?php echo $message; ?>

<?php
$list = mysqli_query($mysqli, 'SELECT id, family, name, patronymic FROM friends ORDER BY family ASC, name ASC');

if ($list && mysqli_num_rows($list) > 0) {
    echo '<div class="links-list">';

    while ($row = mysqli_fetch_assoc($list)) {
        $initials = first_letter($row['name']) . '.';

        if ($row['patronymic'] != '') {
            $initials .= first_letter($row['patronymic']) . '.';
        }

        echo '<a href="?p=delete&id=' . (int)$row['id'] . '">' . e($row['family'] . ' ' . $initials) . '</a>';
    }

    echo '</div>';
} else {
    echo '<p class="empty">Записей пока нет</p>';
}
?>
