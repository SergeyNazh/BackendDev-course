<?php
    namespace Models\Articles;

    use Models\ActiveRecord;
    use Models\Users\User;
    use Models\Comments\Comment;

    class Article extends ActiveRecord {
        protected $name;
        protected $text;
        protected $authorId;
        protected $createdAt;
        protected $author;
        protected $comments;

        public function GetName() : string {
            return $this->name;
        }

        public function SetName(string $name) {
            return $this->name = $name;
        }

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

        public function GetCreatedAt() : string {
            return $this->createdAt;
        }

        public function GetAuthor() : User {
            if ($this->author === null) {
                $this->author = User::GetById($this->authorId);
            }
            return $this->author;
        }

        public function GetComments() : array {
            if ($this->comments === null) {
                $this->comments = Comment::GetByArticleId($this->GetId());
            }
            return $this->comments;
        }

        protected static function GetTableName() : string {
            return "Articles";
        }
    }
?>