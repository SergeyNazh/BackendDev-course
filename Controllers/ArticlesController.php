<?php
    namespace Controllers;

    use Models\Articles\Article;
    use Models\Users\User;

    require_once __DIR__ . "\\ControllerBase.php";

    class ArticlesController extends ControllerBase {
        
        public function GetAll() {
            $articles = Article::GetAll();
            parent::View("MultipleArticlesView", ["articles" => $articles], "Статьи");
        }

        public function Get(int $id) {
            $article = Article::GetById($id);
            if ($article === null) {
                echo("<h1>Статья не найдена</h1>");
                return;
            }
            parent::View("SingleArticleView", ["article" => $article]);
        }

        public function Add() {
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $article = new Article();
                $article->SetAuthorId($_POST["author-id"]);
                $article->SetName($_POST["name"]);
                $article->SetText($_POST["text"]);
                $article->Save();
                header("Location: http://localhost/Lab11/articles/" . $article->GetId());
                exit();
            }
            else {
                $users = User::GetAll();
                parent::View("AddArticleView", ["users" => $users], "Добавление статьи");
            }
        }

        public function Edit(int $id) {
            $article = Article::GetById($id);
            if ($article === null) {
                echo("<h1>Статья не найдена</h1>");
                return;
            }

            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $article->SetName($_POST["name"]);
                $article->SetText($_POST["text"]);
                $article->Save();
                header("Location: http://localhost/Lab11/articles/" . $id);
                exit();
            }
            else {
                parent::View("EditArticleView", ["article" => $article], "Изменение статьи № $id");
            }
        }

        public function Delete(int $id) {
            $article = Article::GetById($id);
            if ($article === null) {
                echo("<h1>Статья не найдена</h1>");
                return;
            }

            $article->Delete();
            header("Location: http://localhost/Lab11/articles");
            exit();
        }
    }
?>