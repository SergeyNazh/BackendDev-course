<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo($title); ?></title>
</head>
<body>
    <main>
        <?php
            echo("<h1>" . $article["Name"] . "</h1>");
            echo("<p>" . $article["Text"] . "</p>");
            echo("<p>" . $article["AuthorName"] . " - " . $article["CreatedAt"] . "</p>");
        ?>
    </main>
</body>
</html>