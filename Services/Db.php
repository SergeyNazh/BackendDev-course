<?php
namespace Services;

class Db {
    private static $instance;
    private $pdo;

    private function __construct() {
        $dbOptions = require __DIR__ . "/../dbOptions.php";
        $this->pdo = new \PDO("sqlite:" . $dbOptions["dataSource"], null, null, [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC
        ]);
    }

    public function Query(string $sql, array $params = [], string $className = "stdClass"): array {
        $sth = $this->pdo->prepare($sql);
        $sth->execute($params);
        return $sth->fetchAll(\PDO::FETCH_CLASS, $className);
    }

    public static function GetInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
}