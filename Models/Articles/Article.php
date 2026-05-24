<?php
    namespace Models\Articles;

    use Models\ActiveRecord;
    use Models\Users\User;

    class Article extends ActiveRecord {
        protected $name;
        protected $text;
        protected $authorId;
        protected $createdAt;
        protected $author;

        public function GetName() {
            return $this->name;
        }

        public function SetName(string $name) {
            return $this->name = $name;
        }

        public function GetText() {
            return $this->text;
        }

        public function SetText(string $text) {
            return $this->text = $text;
        }

        public function GetAuthorId() {
            return $this->authorId;
        }

        public function SetAuthorId(int $authorId) {
            return $this->authorId = $authorId;
        }

        public function GetCreatedAt() {
            return $this->createdAt;
        }

        public function GetAuthor() {
            if ($this->author === null) {
                $this->author = User::GetById($this->authorId);
            }
            return $this->author;
        }

        protected static function GetTableName() : string {
            return "Articles";
        }
    }
?>