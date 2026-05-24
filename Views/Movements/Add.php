<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Новое движение' ?></title>
    <link rel="stylesheet" href="http://localhost/Kursach/styles/styles.css">
</head>
<body>

    <div class="nav">
        <a href="/?route=products">📦 Товары</a>
        <a href="/?route=movements">📋 История движений</a>
    </div>

    <h1>Новое движение</h1>
    <p><strong>Товар:</strong> <?= htmlspecialchars($product->GetName()) ?> 
       (Текущее количество: <b><?= $product->GetQuantity() ?></b>)</p>

    <form method="POST">
        <p>
            <strong>Тип операции:</strong><br><br>
            <label><input type="radio" name="type" value="in" checked> Приход (увеличение остатка)</label><br><br>
            <label><input type="radio" name="type" value="out"> Расход (уменьшение остатка)</label>
        </p>

        <p>
            <strong>Количество:</strong><br>
            <input type="number" name="quantity" min="1" required>
        </p>

        <p>
            <strong>Примечание:</strong><br>
            <textarea name="notes" rows="4" cols="60"></textarea>
        </p>

        <button type="submit">Сохранить движение</button>
        <a href="http://localhost/Kursach/products" class="btn btn-cancel">Отмена</a>
    </form>

</body>
</html>