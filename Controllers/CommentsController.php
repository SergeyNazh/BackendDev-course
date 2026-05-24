<?php
    namespace Controllers;

    use Models\Articles\Article;
    use Models\Comments\Comment;

    require_once __DIR__ . "\\ControllerBase.php";

    class CommentsController extends ControllerBase {

        public function Add(int $articleId) {
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $article = Article::GetById($articleId);
                if ($article === null) {
                    echo("<h1>Статья не найдена</h1>");
                    return;
                }
                $comment = new Comment();
                $comment->SetAuthorId(2);
                $comment->SetArticleId($articleId);
                $comment->SetText($_POST["text"]);
                $comment->Save();
                header("Location: http://localhost/Lab11/articles/" . $articleId . '#'. $comment->GetId());
                exit();
            }
            else {
                http_response_code(405);
                exit();
            }
        }
    }
?>