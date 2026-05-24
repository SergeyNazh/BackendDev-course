<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <style>
        table {
            width: 100%;
            margin-bottom: 20px;
            border: 1px solid #dddddd;
            border-collapse: collapse; 
        }

        table tr {
            cursor: pointer;
        }

        table th {
            font-weight: bold;
            padding: 5px;
            background: #efefef;
            border: 1px solid #dddddd;
            pointer-events: none;
        }

        table td {
            border: 1px solid #dddddd;
            padding: 5px;
        }
    </style>
</head>
<body>
    <main>
        <a href="http://localhost/Lab11/articles/add">Добавить статью</a>
        <?php
            $articlesTable = "<table id=\"articles-table\">
            <thead>
                <tr>
                    <th>Название</th>
                    <th>Автор</th>
                    <th>Дата создания</th>
                </tr>
            </thead>
            <tbody>";
            
            foreach ($articles as $article) {
                $articlesTable .= "<tr " . "article-id=\"" . $article->GetId() . "\"><td>" . $article->GetName() 
                . "</td><td>" . $article->GetAuthor()->GetNickName()
                . "</td><td>" . $article->GetCreatedAt()
                . "</td></tr>";
            }

            $articlesTable .= "</tbody></table>";

            echo($articlesTable);
        ?>
    </main>
    <script>
        const articlesTable = document.getElementById("articles-table");
        articlesTable.addEventListener("click", (e) => {
            if (e.target && e.target.parentNode && e.target.parentNode.tagName == "TR") {
                const articleId = e.target.parentNode.getAttribute("article-id");
                window.location.href = `http://localhost/Lab11/articles/${articleId}`;
            }
        });
    </script>
</body>
</html>