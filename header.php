<link rel="stylesheet" href="style.css">
<header>
    
<title><?= $page_title ?></title>
    
    <nav>
        <?php
        $menu_links = [
            ['name'=>'О нас','link'=>'about.php'],
            ['name'=>'Контакты','link'=>'contacts.php']
        ];
        foreach ($menu_links as $item):
            $active = ($item['link'] === basename($_SERVER['PHP_SELF'])) ? 'class="selected_menu"' : '';
        ?>
            <a href="<?= $item['link'] ?>" <?= $active ?>><?= $item['name'] ?></a>
        <?php endforeach; ?>
    </nav>
</header>
