<?php
    namespace Services;

    class Db {
        private $pdo;

        public function __construct() {
            $dbOptions = require __DIR__ . "\\..\\dbOptions.php";
            $this->pdo = new \PDO("sqlite:" . $dbOptions["dataSource"]);
        }

        public function Query(string $sql, $params = []) : ?array {
            $sth = $this->pdo->prepare($sql);
            $result = $sth->execute($params);
            
            if (false === $result) {
                return null;
            }
            
            return $sth->fetchAll();
        }
    }
?>