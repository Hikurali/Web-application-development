<?php
if (!defined('IN_APP')) {
    header('Location: index.php');
    exit;
}

require_once 'db.php';

$message = '';

if (isset($_POST['button']) && $_POST['button'] == 'Добавить запись') {
    $mysqli = db_connect();

    if (!$mysqli) {
        $message = '<p class="message error">Ошибка подключения к БД: ' . e(mysqli_connect_error()) . '</p>';
    } else {
        $family = mysqli_real_escape_string($mysqli, trim($_POST['family']));
        $name = mysqli_real_escape_string($mysqli, trim($_POST['name']));
        $patronymic = mysqli_real_escape_string($mysqli, trim($_POST['patronymic']));
        $gender = mysqli_real_escape_string($mysqli, $_POST['gender']);
        $birthday = mysqli_real_escape_string($mysqli, $_POST['birthday']);
        $phone = mysqli_real_escape_string($mysqli, trim($_POST['phone']));
        $address = mysqli_real_escape_string($mysqli, trim($_POST['address']));
        $email = mysqli_real_escape_string($mysqli, trim($_POST['email']));
        $note = mysqli_real_escape_string($mysqli, trim($_POST['note']));

        if ($family == '' || $name == '') {
            $message = '<p class="message error">Ошибка: заполните фамилию и имя</p>';
        } else {
            $birthdaySql = ($birthday == '') ? 'NULL' : "'" . $birthday . "'";

            $sql = "INSERT INTO friends
                (family, name, patronymic, gender, birthday, phone, address, email, note)
                VALUES
                ('$family', '$name', '$patronymic', '$gender', $birthdaySql, '$phone', '$address', '$email', '$note')";

            if (mysqli_query($mysqli, $sql)) {
                $message = '<p class="message success">Запись добавлена</p>';
                $_POST = array();
            } else {
                $message = '<p class="message error">Ошибка: запись не добавлена</p>';
            }
        }
    }
}
?>

<h2>Добавление записи</h2>
<?php echo $message; ?>

<form method="post" action="?p=add" class="contact-form">
    <label>
        Фамилия
        <input type="text" name="family" value="<?php echo form_value('family'); ?>" required>
    </label>

    <label>
        Имя
        <input type="text" name="name" value="<?php echo form_value('name'); ?>" required>
    </label>

    <label>
        Отчество
        <input type="text" name="patronymic" value="<?php echo form_value('patronymic'); ?>">
    </label>

    <label>
        Пол
        <select name="gender">
            <option value="Мужской">Мужской</option>
            <option value="Женский">Женский</option>
        </select>
    </label>

    <label>
        Дата рождения
        <input type="date" name="birthday" value="<?php echo form_value('birthday'); ?>">
    </label>

    <label>
        Телефон
        <input type="text" name="phone" value="<?php echo form_value('phone'); ?>">
    </label>

    <label>
        Адрес
        <input type="text" name="address" value="<?php echo form_value('address'); ?>">
    </label>

    <label>
        E-mail
        <input type="email" name="email" value="<?php echo form_value('email'); ?>">
    </label>

    <label class="wide">
        Комментарий
        <textarea name="note"><?php echo form_value('note'); ?></textarea>
    </label>

    <input type="submit" name="button" value="Добавить запись">
</form>
