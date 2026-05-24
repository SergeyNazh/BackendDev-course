<?php
    namespace Services;

    class Db {
        private static $instance;
        private $pdo;

        public function __construct() {
            $dbOptions = require __DIR__ . "\\..\\dbOptions.php";
            $this->pdo = new \PDO("sqlite:" . $dbOptions["dataSource"]);
        }

        public function Query(string $sql, $params = [], string $className = "stdClass") : ?array {
            $sth = $this->pdo->prepare($sql);
            $result = $sth->execute($params);
            
            if (false === $result) {
                return null;
            }
            
            return $sth->fetchAll(\PDO::FETCH_CLASS, $className);
        }

        public static function GetInstance() : self {
            if (self::$instance === null) {
                self::$instance = new self();
            }
            return self::$instance;
        }
    }
?>