<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo($title); ?></title>
    <style>
        form {
            display: flex;
            flex-direction: column;
            width: 200px;
            gap: 10px;
        }

        textarea {
            min-height: 100px;
        }
    </style>
</head>
<body>
    <main>
        <?php echo("<h1>Добавление статьи</h1>"); ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Название" required>
            <textarea type="text" name="text" placeholder="Текст" required></textarea>
            <select name="author-id">
                <?php
                    $selected = false;
                    foreach ($users as $user) {
                        echo("<option value=\"" . $user->GetId() . "\"" . (!$selected ? ">" : "selected >") . $user->GetNickName() . "</option>");
                        $selected = true;
                    }
                ?>
            </select>
            <input type="submit" value="Добавить">
        </form>
    </main>
</body>
</html>