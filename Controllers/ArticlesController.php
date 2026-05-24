<?php
    namespace Controllers;

    use Services\Db;

    require_once __DIR__ . "\\ControllerBase.php";

    class ArticlesController extends ControllerBase {
        private $db;

        public function __construct() {
            $this->db = new Db();
        }
        
        public function GetAll() {
            $articles = $this->db->Query("SELECT a.Id, a.Name, u.NickName AS AuthorName, a.CreatedAt FROM Articles a JOIN Users u ON u.Id = a.AuthorId");
            parent::View("MultipleArticlesView", ["articles" => $articles], "Статьи");
        }

        public function Get(string $id) {
            $articles = $this->db->Query(
                "SELECT 
                    a.Name, 
                    a.Text, 
                    u.NickName AS AuthorName, 
                    a.CreatedAt 
                FROM Articles a 
                JOIN Users u ON 
                    u.Id = a.AuthorId 
                WHERE a.Id = :id", [":id" => $id]);
            if (!$articles || count($articles) != 1) {
                echo "<h1>Статья не найдена</h1>";
                return;
            }

            parent::View("SingleArticleView", ["article" => $articles[0]]);
        }
    }
?>