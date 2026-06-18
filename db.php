<?php
if (!defined('IN_APP')) {
    header('Location: index.php');
    exit;
}

function db_connect()
{
    $host = 'localhost';
    $user = 'root';
    $password = '';
    $database = 'friends';

    mysqli_report(MYSQLI_REPORT_OFF);

    $mysqli = @mysqli_connect($host, $user, $password, $database);

    if ($mysqli) {
        mysqli_set_charset($mysqli, 'utf8mb4');
    }

    return $mysqli;
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function form_value($name, $default = '')
{
    if (isset($_POST[$name])) {
        return e($_POST[$name]);
    }

    return e($default);
}
