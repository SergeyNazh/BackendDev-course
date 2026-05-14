<?php

function getViewer(PDO $pdo): string
{
    $sort = $_GET['sort'] ?? 'id';
    $page = max(1, (int)($_GET['page'] ?? 1));
    $perPage = 10;
    $offset = ($page - 1) * $perPage;

    $orderBy = match($sort) {
        'surname' => 'surname ASC, name ASC',
        'date'    => 'date ASC',
        default   => 'id DESC'
    };

    $stmt = $pdo->prepare("SELECT * FROM contacts ORDER BY $orderBy LIMIT :offset, :perPage");
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $total = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
    $totalPages = ceil($total / $perPage);

    $html = '<h2>Список контактов</h2>';

    if (empty($rows)) {
        return $html . '<p>Записей пока нет.</p>';
    }

    $html .= '<table>';
    $html .= '<tr>
            <th>ID</th>
            <th>Фамилия</th>
            <th>Имя</th>
            <th>Отчество</th>
            <th>Пол</th>
            <th>Дата рождения</th>
            <th>Телефон</th>
            <th>Email</th>
          </tr>';

    foreach ($rows as $row) {
        $html .= '<tr>';
        $html .= "<td>{$row['id']}</td>";
        $html .= "<td>" . htmlspecialchars($row['surname'] ?? '') . "</td>";
        $html .= "<td>" . htmlspecialchars($row['name'] ?? '') . "</td>";
        $html .= "<td>" . htmlspecialchars($row['lastname'] ?? '') . "</td>";
        $html .= "<td>" . htmlspecialchars($row['gender'] ?? '') . "</td>";
        $html .= "<td>" . htmlspecialchars($row['date'] ?? '') . "</td>";
        $html .= "<td>" . htmlspecialchars($row['phone'] ?? '') . "</td>";
        $html .= "<td>" . htmlspecialchars($row['email'] ?? '') . "</td>";
        $html .= '</tr>';
    }
    $html .= '</table>';

    if ($totalPages > 1) {
        $html .= '<div style="margin:25px 0; text-align:center; font-size:18px;">
                    Страницы: ';
        for ($i = 1; $i <= $totalPages; $i++) {
            $style = ($i == $page) ? 'style="border:2px solid #000; padding:5px 12px; font-weight:bold;"' : '';
            $html .= "<a href='index.php?action=view&sort=$sort&page=$i' $style>$i</a> ";
        }
        $html .= '</div>';
    }

    return $html;
}

echo getViewer($pdo);