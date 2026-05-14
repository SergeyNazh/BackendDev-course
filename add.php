<?php
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "INSERT INTO contacts (surname, name, lastname, gender, date, phone, location, email, comment)
            VALUES (:surname, :name, :lastname, :gender, :date, :phone, :location, :email, :comment)";

    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([
            ':surname'   => $_POST['surname'] ?? '',
            ':name'      => $_POST['name'] ?? '',
            ':lastname'  => $_POST['lastname'] ?? '',
            ':gender'    => $_POST['gender'] ?? '',
            ':date'      => $_POST['date'] ?? null,
            ':phone'     => $_POST['phone'] ?? '',
            ':location'  => $_POST['location'] ?? '',
            ':email'     => $_POST['email'] ?? '',
            ':comment'   => $_POST['comment'] ?? ''
        ]);
        $message = '<p class="success">Запись успешно добавлена!</p>';
    } catch (Exception $e) {
        $message = '<p class="error">Ошибка: запись не добавлена.</p>';
    }
}

include 'form.php';