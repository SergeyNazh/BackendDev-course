<?php

function getMenu(string $active = 'view'): string
{
    $menuItems = [
        'view'   => 'Просмотр',
        'add'    => 'Добавление записи',
        'edit'   => 'Редактирование записи',
        'delete' => 'Удаление записи'
    ];

    $html = '<div class="submenu">';

    foreach ($menuItems as $key => $title) {
        $class = ($active === $key) ? 'select' : '';
        $html .= "<a href='index.php?action=$key' class='$class'>$title</a>";
    }

    $html .= '</div>';

    if ($active === 'view') {
        $sort = $_GET['sort'] ?? 'id';
        $sortItems = [
            'id'    => 'По порядку добавления',
            'surname' => 'По фамилии',
            'date'  => 'По дате рождения'
        ];

        $html .= '<div class="submenu" style="font-size:0.9em; margin-top:5px;">';
        foreach ($sortItems as $s => $t) {
            $class = ($sort === $s) ? 'select' : '';
            $html .= "<a href='index.php?action=view&sort=$s' class='$class'>$t</a>";
        }
        $html .= '</div>';
    }

    return $html;
}