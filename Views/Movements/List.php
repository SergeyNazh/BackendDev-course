<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'История движений' ?></title>
    <link rel="stylesheet" href="http://localhost/Kursach/styles/styles.css">
</head>
<body>

    <div class="nav">
        <a href="http://localhost/Kursach/products">📦 Товары</a>
        <a href="http://localhost/Kursach/movements">📋 История движений</a>
    </div>

    <h1>История движений по складу</h1>

    <table class="table">
        <thead>
            <tr>
                <th>Дата и время</th>
                <th>Товар</th>
                <th>Тип</th>
                <th>Количество</th>
                <th>Примечание</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($movements as $m): ?>
            <tr>
                <td><?= htmlspecialchars($m->GetCreatedAt()) ?></td>
                <td><?= htmlspecialchars($m->GetProduct()->GetName()) ?></td>
                <td>
                    <?php if ($m->GetType() === 'in'): ?>
                        <span class="status in">Приход ▲</span>
                    <?php else: ?>
                        <span class="status out">Расход ▼</span>
                    <?php endif; ?>
                </td>
                <td class="quantity"><?= $m->GetQuantity() ?></td>
                <td><?= htmlspecialchars($m->GetNotes() ?? '—') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>