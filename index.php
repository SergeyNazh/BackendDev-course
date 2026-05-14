<?php

$dbFile = __DIR__ . '/contacts.db';

try {
    $pdo = new PDO("sqlite:" . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}

$pdo->exec("CREATE TABLE IF NOT EXISTS contacts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    surname TEXT NOT NULL,
    name TEXT NOT NULL,
    lastname TEXT,
    gender TEXT,
    date TEXT,
    phone TEXT,
    location TEXT,
    email TEXT,
    comment TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");

$action = $_GET['action'] ?? 'view';

include 'menu.php';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Записная книжка</title>
    <link rel="stylesheet" href="styles/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Lemonada:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

    <header>
        <?= getMenu($action); ?>
    </header>

    <main>
        <?php
        switch($action) {
            case 'add':
                include 'add.php';
                break;
            case 'edit':
                include 'edit.php';
                break;
            case 'delete':
                include 'delete.php';
                break;
            default:
                include 'viewer.php';
        }
        ?>
    </main>

    <footer>
        <p>Записная книжка © <?= date('Y') ?></p>
    </footer>

</body>
</html>