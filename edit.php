<?php

$message = '';
$currentId = $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $sql = "UPDATE contacts 
            SET surname = :surname,
                name = :name,
                lastname = :lastname,
                gender = :gender,
                date = :date,
                phone = :phone,
                location = :location,
                email = :email,
                comment = :comment
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    
    $result = $stmt->execute([
        ':surname'   => $_POST['surname'] ?? '',
        ':name'      => $_POST['name'] ?? '',
        ':lastname'  => $_POST['lastname'] ?? '',
        ':gender'    => $_POST['gender'] ?? '',
        ':date'      => $_POST['date'] ?? null,
        ':phone'     => $_POST['phone'] ?? '',
        ':location'  => $_POST['location'] ?? '',
        ':email'     => $_POST['email'] ?? '',
        ':comment'   => $_POST['comment'] ?? '',
        ':id'        => $_POST['id']
    ]);

    if ($result) {
        $message = '<p class="success">Запись успешно обновлена!</p>';
        $currentId = $_POST['id'];
    } else {
        $message = '<p class="error">Ошибка при обновлении записи.</p>';
    }
}

$stmt = $pdo->query("SELECT id, surname, name FROM contacts ORDER BY surname ASC, name ASC");
$allRecords = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$currentId && !empty($allRecords)) {
    $currentId = $allRecords[0]['id'];
}

$currentRow = null;
if ($currentId) {
    $stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = ?");
    $stmt->execute([$currentId]);
    $currentRow = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<div style="text-align: center; margin: 20px 0;">
    <h2>Редактирование записи</h2>
    <?= $message ?>

    <div style="margin: 20px 0; padding: 10px; background: #f0f0f0; border-radius: 5px;">
        <?php if (empty($allRecords)): ?>
            <p>Записей пока нет.</p>
        <?php else: ?>
            <?php foreach ($allRecords as $row): ?>
                <a href="index.php?action=edit&id=<?= $row['id'] ?>" 
                   style="margin: 0 8px; text-decoration: none; 
                          <?= ($row['id'] == $currentId) ? 'color:red; font-weight:bold; text-decoration:underline;' : 'color:var(--color_a);' ?>">
                    <?= htmlspecialchars($row['surname'] . ' ' . $row['name']) ?>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <?php if ($currentRow): ?>
        <form method="post" style="display: inline-block; text-align: left;">
            <input type="hidden" name="id" value="<?= $currentRow['id'] ?>">

            <?php 

            $row = $currentRow;
            $button = "Сохранить изменения";
            include 'form.php'; 
            ?>
        </form>
    <?php endif; ?>
</div>