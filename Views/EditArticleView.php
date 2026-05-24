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
        <?php echo("<h1>Редактирование статьи \"" . $article->GetName() . "\"</h1>"); ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Название" value="<?php echo($article->GetName()); ?>" required>
            <textarea type="text" name="text" placeholder="Текст"><?php echo($article->GetText()); ?></textarea>
            <input type="submit" value="Сохранить">
        </form>
    </main>
</body>
</html>