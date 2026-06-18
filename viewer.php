<?php
if (!defined('IN_APP')) {
    header('Location: index.php');
    exit;
}

require_once 'db.php';

function getFriendsList($type, $page)
{
    $mysqli = db_connect();

    if (!$mysqli) {
        return '<p class="message error">Ошибка подключения к БД: ' . e(mysqli_connect_error()) . '</p>';
    }

    $sorts = array(
        'byid' => array(
            'label' => 'По добавлению',
            'sql' => 'id ASC'
        ),
        'fam' => array(
            'label' => 'По фамилии',
            'sql' => 'family ASC, name ASC'
        ),
        'birth' => array(
            'label' => 'По дате рождения',
            'sql' => 'birthday ASC, family ASC'
        )
    );

    if (!isset($sorts[$type])) {
        $type = 'byid';
    }

    if ($page < 0) {
        $page = 0;
    }

    $countResult = mysqli_query($mysqli, 'SELECT COUNT(*) AS total FROM friends');

    if (!$countResult) {
        return '<p class="message error">Ошибка базы данных: ' . e(mysqli_error($mysqli)) . '</p>';
    }

    $countRow = mysqli_fetch_assoc($countResult);
    $total = (int)$countRow['total'];

    if ($total == 0) {
        return '<p class="empty">В таблице нет данных</p>';
    }

    $perPage = 10;
    $pages = (int)ceil($total / $perPage);

    if ($page >= $pages) {
        $page = $pages - 1;
    }

    $start = $page * $perPage;
    $order = $sorts[$type]['sql'];

    $sql = 'SELECT * FROM friends ORDER BY ' . $order . ' LIMIT ' . $start . ', ' . $perPage;
    $result = mysqli_query($mysqli, $sql);

    if (!$result) {
        return '<p class="message error">Ошибка базы данных: ' . e(mysqli_error($mysqli)) . '</p>';
    }

    $firstRecord = $start + 1;
    $lastRecord = min($start + $perPage, $total);

    $out = '<div class="viewer-toolbar">';
    $out .= '<div>';
    $out .= '<h2>Просмотр записей</h2>';
    $out .= '<p class="viewer-summary">Показаны записи ' . $firstRecord . '-' . $lastRecord . ' из ' . $total . '</p>';
    $out .= '</div>';
    $out .= '<div class="sort-panel">';
    $out .= '<span>Сортировка:</span>';

    foreach ($sorts as $key => $sort) {
        if ($key == $type) {
            $out .= '<span class="active-sort">' . e($sort['label']) . '</span>';
        } else {
            $out .= '<a href="?p=viewer&sort=' . $key . '&pg=0">' . e($sort['label']) . '</a>';
        }
    }

    $out .= '</div>';
    $out .= '</div>';

    $out .= '<table>';
    $out .= '<tr>';
    $out .= '<th>Фамилия</th>';
    $out .= '<th>Имя</th>';
    $out .= '<th>Отчество</th>';
    $out .= '<th>Пол</th>';
    $out .= '<th>Дата рождения</th>';
    $out .= '<th>Телефон</th>';
    $out .= '<th>Адрес</th>';
    $out .= '<th>E-mail</th>';
    $out .= '<th>Комментарий</th>';
    $out .= '</tr>';

    while ($row = mysqli_fetch_assoc($result)) {
        $out .= '<tr>';
        $out .= '<td>' . e($row['family']) . '</td>';
        $out .= '<td>' . e($row['name']) . '</td>';
        $out .= '<td>' . e($row['patronymic']) . '</td>';
        $out .= '<td>' . e($row['gender']) . '</td>';
        $out .= '<td>' . e($row['birthday']) . '</td>';
        $out .= '<td>' . e($row['phone']) . '</td>';
        $out .= '<td>' . e($row['address']) . '</td>';
        $out .= '<td>' . e($row['email']) . '</td>';
        $out .= '<td>' . e($row['note']) . '</td>';
        $out .= '</tr>';
    }

    $out .= '</table>';

    if ($pages > 1) {
        $out .= '<div id="pages">';

        if ($page > 0) {
            $out .= '<a class="page-control" href="?p=viewer&sort=' . $type . '&pg=' . ($page - 1) . '">Назад</a>';
        } else {
            $out .= '<span class="page-control page-disabled">Назад</span>';
        }

        for ($i = 0; $i < $pages; $i++) {
            if ($i == $page) {
                $out .= '<span class="current-page">' . ($i + 1) . '</span>';
            } else {
                $out .= '<a href="?p=viewer&sort=' . $type . '&pg=' . $i . '">' . ($i + 1) . '</a>';
            }
        }

        if ($page < $pages - 1) {
            $out .= '<a class="page-control" href="?p=viewer&sort=' . $type . '&pg=' . ($page + 1) . '">Вперед</a>';
        } else {
            $out .= '<span class="page-control page-disabled">Вперед</span>';
        }

        $out .= '</div>';
    }

    return $out;
}
