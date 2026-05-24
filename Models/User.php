<?php
namespace Models;

use Services\Db;

class User extends ActiveRecord {
    protected $login;
    protected $password;
    protected $fullName;
    protected $createdAt;

    public function GetLogin(): string { 
        return $this->login; 
    }

    public function GetPassword() : string {
        return $this->password;
    }

    public function GetFullName(): string { 
        return $this->fullName ?? ""; 
    }

    protected static function GetTableName(): string {
        return "Users";
    }

    public static function FindByLogin(string $login): ?self {
        $db = Db::GetInstance();
        $result = $db->Query(
            "SELECT * FROM Users WHERE Login = :login LIMIT 1",
            [':login' => $login],
            static::class
        );
        return $result ? $result[0] : null;
    }
}