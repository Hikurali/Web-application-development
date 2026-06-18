<?php
if (!defined('IN_APP')) {
    header('Location: index.php');
    exit;
}

function getMenu()
{
    $page = isset($_GET['p']) ? $_GET['p'] : 'viewer';
    $sort = isset($_GET['sort']) ? $_GET['sort'] : 'byid';

    if (!in_array($sort, array('byid', 'fam', 'birth'))) {
        $sort = 'byid';
    }

    $menu = '<div id="menu">';

    $items = array(
        'viewer' => 'Просмотр',
        'add' => 'Добавление записи',
        'edit' => 'Редактирование записи',
        'delete' => 'Удаление записи'
    );

    foreach ($items as $key => $text) {
        $class = ($page == $key) ? ' class="selected"' : '';
        $menu .= '<a href="?p=' . $key . '"' . $class . '>' . $text . '</a>';
    }

    if ($page == 'viewer') {
        $menu .= '<div id="submenu">';

        $sorts = array(
            'byid' => 'По добавлению',
            'fam' => 'По фамилии',
            'birth' => 'По дате рождения'
        );

        foreach ($sorts as $key => $text) {
            $class = ($sort == $key) ? ' class="selected"' : '';
            $menu .= '<a href="?p=viewer&sort=' . $key . '"' . $class . '>' . $text . '</a>';
        }

        $menu .= '</div>';
    }

    $menu .= '</div>';

    return $menu;
}
