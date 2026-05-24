<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Редактирование товара' ?></title>
    <link rel="stylesheet" href="http://localhost/Kursach/styles/styles.css">
</head>
<body>

    <div class="nav">
        <a href="http://localhost/Kursach/products">📦 Товары</a>
        <a href="http://localhost/Kursach/movements">📋 История движений</a>
    </div>

    <h1>Редактирование товара</h1>

    <form method="POST">
        <p>
            <strong>Название товара:</strong><br>
            <input type="text" name="name" value="<?= htmlspecialchars($product->GetName()) ?>" required>
        </p>
        <p>
            <strong>Количество:</strong><br>
            <input type="number" name="quantity" value="<?= $product->GetQuantity() ?>" min="0" required>
        </p>
        <p>
            <strong>Цена (₽):</strong><br>
            <input type="number" step="0.01" name="price" value="<?= $product->GetPrice() ?>" required>
        </p>
        
        <button type="submit">Сохранить изменения</button>
        <a href="http://localhost/Kursach/products" class="btn btn-cancel">Отмена</a>
    </form>

</body>
</html>