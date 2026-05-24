<?php
    namespace Models\Comments;

    use Models\ActiveRecord;
    use Models\Users\User;
    use Models\Articles\Article;
    use Services\Db;

    class Comment extends ActiveRecord {
        protected $text;
        protected $authorId;
        protected $articleId;
        protected $createdAt;
        protected $author;
        protected $article;

        public function GetText() : string {
            return $this->text;
        }

        public function SetText(string $text) {
            return $this->text = $text;
        }

        public function GetAuthorId() : int {
            return $this->authorId;
        }

        public function SetAuthorId(int $authorId) {
            return $this->authorId = $authorId;
        }

        public function GetArticleId() : int {
            return $this->articleId;
        }

        public function SetArticleId(int $articleId) {
            return $this->articleId = $articleId;
        }

        public function GetCreatedAt() : string {
            return $this->createdAt;
        }

        public function GetAuthor() : User {
            if ($this->author === null) {
                $this->author = User::GetById($this->authorId);
            }
            return $this->author;
        }

        public function GetArticle() : Article {
            if ($this->article === null) {
                $this->article = Article::GetById($this->articleId);
            }
            return $this->article;
        }

        public static function GetByArticleId(int $articleId) : array {
            $db = Db::GetInstance();
            $sql = "SELECT * FROM " . static::GetTableName() . " WHERE ArticleId = :artiсleId ORDER BY CreatedAt";
            return $db->Query($sql, [":artiсleId" => $articleId], static::class);
        }

        protected static function GetTableName() : string {
            return "Comments";
        }
    }
?>