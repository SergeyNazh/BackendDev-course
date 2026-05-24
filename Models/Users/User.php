<?php
    namespace Models\Users;

    use Models\ActiveRecord;

    class User extends ActiveRecord {
        protected $id;
        protected $nickName;
        protected $email;
        protected $isConfirmed;
        protected $role;
        protected $passwordHash;
        protected $authToken;
        protected $createdAt;

        public function GetNickName() {
            return $this->nickName;
        }

        public function GetEmail() {
            return $this->email;
        }

        public function GetIsConfirmed() {
            return $this->isConfirmed;
        }

        public function GetRole() {
            return $this->role;
        }

        public function GetPasswordHash() {
            return $this->passwordHash;
        }

        public function GetAuthToken() {
            return $this->authToken;
        }

        public function GetCreatedAt() {
            return $this->createdAt;
        }

        protected static function GetTableName() : string {
            return "Users";
        }
    }
?>