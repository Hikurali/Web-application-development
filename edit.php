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

if (isset($_POST['button']) && $_POST['button'] == 'Изменить запись') {
    $id = (int)$_POST['id'];

    $family = mysqli_real_escape_string($mysqli, trim($_POST['family']));
    $name = mysqli_real_escape_string($mysqli, trim($_POST['name']));
    $patronymic = mysqli_real_escape_string($mysqli, trim($_POST['patronymic']));
    $gender = mysqli_real_escape_string($mysqli, $_POST['gender']);
    $birthday = mysqli_real_escape_string($mysqli, $_POST['birthday']);
    $phone = mysqli_real_escape_string($mysqli, trim($_POST['phone']));
    $address = mysqli_real_escape_string($mysqli, trim($_POST['address']));
    $email = mysqli_real_escape_string($mysqli, trim($_POST['email']));
    $note = mysqli_real_escape_string($mysqli, trim($_POST['note']));

    if ($id <= 0 || $family == '' || $name == '') {
        $message = '<p class="message error">Ошибка: запись не изменена</p>';
    } else {
        $birthdaySql = ($birthday == '') ? 'NULL' : "'" . $birthday . "'";

        $sql = "UPDATE friends SET
            family='$family',
            name='$name',
            patronymic='$patronymic',
            gender='$gender',
            birthday=$birthdaySql,
            phone='$phone',
            address='$address',
            email='$email',
            note='$note'
            WHERE id=$id";

        if (mysqli_query($mysqli, $sql)) {
            $message = '<p class="message success">Запись изменена</p>';
            $_GET['id'] = $id;
        } else {
            $message = '<p class="message error">Ошибка: запись не изменена</p>';
        }
    }
}

$currentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$current = false;

if ($currentId > 0) {
    $res = mysqli_query($mysqli, 'SELECT * FROM friends WHERE id=' . $currentId . ' LIMIT 1');
    $current = mysqli_fetch_assoc($res);
}

if (!$current) {
    $res = mysqli_query($mysqli, 'SELECT * FROM friends ORDER BY family ASC, name ASC LIMIT 1');
    $current = mysqli_fetch_assoc($res);
}

function selected_gender($value, $current)
{
    return ($value == $current) ? ' selected' : '';
}
?>

<h2>Редактирование записи</h2>
<?php echo $message; ?>

<?php
$list = mysqli_query($mysqli, 'SELECT id, family, name FROM friends ORDER BY family ASC, name ASC');

if ($list && mysqli_num_rows($list) > 0) {
    echo '<div class="links-list">';

    while ($row = mysqli_fetch_assoc($list)) {
        $text = e($row['family'] . ' ' . $row['name']);

        if ($current && $row['id'] == $current['id']) {
            echo '<div class="current-link">' . $text . '</div>';
        } else {
            echo '<a href="?p=edit&id=' . (int)$row['id'] . '">' . $text . '</a>';
        }
    }

    echo '</div>';
} else {
    echo '<p class="empty">Записей пока нет</p>';
}
?>

<?php if ($current) { ?>
    <form method="post" action="?p=edit&id=<?php echo (int)$current['id']; ?>" class="contact-form">
        <input type="hidden" name="id" value="<?php echo (int)$current['id']; ?>">

        <label>
            Фамилия
            <input type="text" name="family" value="<?php echo e($current['family']); ?>" required>
        </label>

        <label>
            Имя
            <input type="text" name="name" value="<?php echo e($current['name']); ?>" required>
        </label>

        <label>
            Отчество
            <input type="text" name="patronymic" value="<?php echo e($current['patronymic']); ?>">
        </label>

        <label>
            Пол
            <select name="gender">
                <option value="Мужской"<?php echo selected_gender('Мужской', $current['gender']); ?>>Мужской</option>
                <option value="Женский"<?php echo selected_gender('Женский', $current['gender']); ?>>Женский</option>
            </select>
        </label>

        <label>
            Дата рождения
            <input type="date" name="birthday" value="<?php echo e($current['birthday']); ?>">
        </label>

        <label>
            Телефон
            <input type="text" name="phone" value="<?php echo e($current['phone']); ?>">
        </label>

        <label>
            Адрес
            <input type="text" name="address" value="<?php echo e($current['address']); ?>">
        </label>

        <label>
            E-mail
            <input type="email" name="email" value="<?php echo e($current['email']); ?>">
        </label>

        <label class="wide">
            Комментарий
            <textarea name="note"><?php echo e($current['note']); ?></textarea>
        </label>

        <input type="submit" name="button" value="Изменить запись">
    </form>
<?php } ?>
