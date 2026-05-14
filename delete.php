<?php
$message = '';

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT surname FROM contacts WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $surname = $stmt->fetchColumn();

    if ($surname) {
        $pdo->prepare("DELETE FROM contacts WHERE id = ?")->execute([$_GET['id']]);
        $message = "<p class='success'>Запись с фамилией <b>" . htmlspecialchars($surname) . "</b> удалена.</p>";
    }
}

$all = $pdo->query("SELECT id, surname, name FROM contacts ORDER BY surname, name")->fetchAll();
?>

<div style="text-align:center;">
    <h2>Удаление записи</h2>
    <?= $message ?>

    <?php foreach ($all as $row): ?>
        <p>
            <a href="index.php?action=delete&id=<?= $row['id'] ?>" 
               onclick="return confirm('Удалить <?= htmlspecialchars($row['surname']) ?>?')">
                <?= htmlspecialchars($row['surname'] . ' ' . mb_substr($row['name'],0,1) . '.') ?>
            </a>
        </p>
    <?php endforeach; ?>
</div>