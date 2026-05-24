<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Товары' ?></title>
    <link rel="stylesheet" href="http://localhost/Kursach/styles/styles.css">
</head>
<body>

    <div class="nav">
        <a href="http://localhost/Kursach/products">📦 Товары</a>
        <a href="http://localhost/Kursach/movements">📋 История движений</a>
    </div>

    <h1>Товары на складе</h1>
    <p>
        <a href="http://localhost/Kursach/products/add" class="btn btn-add big-btn">
            + Добавить новый товар
        </a>
    </p>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Наименование</th>
                <th>Количество</th>
                <th>Цена</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
            <tr>
                <td><?= $product->GetId() ?></td>
                <td><?= htmlspecialchars($product->GetName()) ?></td>
                <td class="quantity"><?= $product->GetQuantity() ?></td>
                <td><?= number_format($product->GetPrice(), 2) ?> ₽</td>
                <td>
                    <a href="http://localhost/Kursach/products/<?= $product->GetId() ?>/edit" class="btn btn-edit">Редактировать</a>
                    <a href="http://localhost/Kursach/products/<?= $product->GetId() ?>/movement" class="btn btn-movement">Приход/Расход</a>
                    <a href="http://localhost/Kursach/products/<?= $product->GetId() ?>/delete" 
                       class="btn btn-delete"
                       onclick="return confirm('Удалить товар?')">Удалить</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>