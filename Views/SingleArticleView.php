<!DOCTYPE html>
<html lang="ru">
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
        <?php
            echo("<h1>" . $article->GetName() . "</h1>");
            echo("<p>" . $article->GetText() . "</p>");
            echo("<p>" . $article->GetAuthor()->GetNickName() . " - " . $article->GetCreatedAt() . "</p>");
            if (count($article->GetComments()) == 0) {
                echo("<p>Комментариев пока нет</p>");
            }
            else {
                echo("<h2>Комментарии</h2>");
                echo("<ul>");
                foreach ($article->GetComments() as $comment) {
                    echo("<li id=\"" . $comment->GetId() . "\">" . $comment->GetText() . " - " . $comment->GetAuthor()->GetNickName() . " - " . $comment->GetCreatedAt() . "</li>");
                }
                echo("</ul>");
            }
        ?>
        <form method="POST" action="http://localhost/Lab11/articles/<?php echo($article->GetId()); ?>/comments">
            <textarea name="text" required></textarea>
            <input type="submit" value="Отправить">
        </form>
        <a href="http://localhost/Lab11/articles/<?php echo($article->GetId()); ?>/edit">Редактировать статью</a>
        <a href="http://localhost/Lab11/articles/<?php echo($article->GetId()); ?>/delete">Удалить статью</a>
    </main>
</body>
</html>