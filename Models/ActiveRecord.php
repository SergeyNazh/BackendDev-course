<?php
    namespace Models;

    use Services\Db;

    abstract class ActiveRecord {
        protected $id;

        public function GetId() : int {
            return $this->id;
        }

        public function __set(string $name, $value) {
            $transformedName = $this->TransformName($name);
            $this->$transformedName = $value;
        }

        private function MapPropertiesToDbFormat() {
             $reflector = new \ReflectionObject($this);
             $properties = $reflector->getProperties();
             $mappedProperties = [];

             foreach ($properties as $property) {
                $propertyName = $property->getName();
                $dbPropertyName = ucfirst($propertyName);
                if (method_exists($this, 'Set' . $dbPropertyName) && $this->$propertyName !== null) {
                    $mappedProperties[$dbPropertyName] = $this->$propertyName;
                }
             }

             return $mappedProperties;
        }

        private function Update(array $properties) {
            $sql = "UPDATE " . static::GetTableName() . "\n SET ";
            $parameters = [];
            foreach ($properties as $property => $value) {
                $sql .= $property . " = :" . $property . ", ";
                $parameters[':' . $property] = $value;
            }
            $sql = substr($sql, 0, strlen($sql) - 2);
            $sql .= " WHERE Id = :Id";
            $parameters[":Id"] = $this->id;
            $db = Db::GetInstance();
            $entities = $db->Query($sql, $parameters, static::class);
        }

        private function Insert(array $properties) {
            $sql = "INSERT INTO " . static::GetTableName() . " (";
            $parameters = [];
            foreach ($properties as $property => $value) {
                $sql .= $property . ", ";
            }
            $sql = substr($sql, 0, strlen($sql) - 2);
            $sql .= ") VALUES (";
            foreach ($properties as $property => $value) {
                $sql .= ':' . $property . ", ";
                $parameters[':' . $property] = $value;
            }
            $sql = substr($sql, 0, strlen($sql) - 2);
            $sql .= ") RETURNING Id";
            $db = Db::GetInstance();
            $entities = $db->Query($sql, $parameters, static::class);
            $this->id = $entities[0]->GetId();
        }

        public function Delete() {
            $sql = "DELETE FROM " . $this->GetTableName() . " WHERE Id = :id";
            $parameters = [":id" => $this->id];
            $db = Db::GetInstance();
            $entities = $db->Query($sql, $parameters, static::class);
        }

        private function TransformName(string $name) {
            return lcfirst($name);
        }

        public static function GetAll() : array {
            $db = Db::GetInstance();
            return $db->Query("SELECT * FROM " . static::GetTableName(), [], static::class);
        }

        public static function GetById(int $id) : ?self {
            $db = Db::GetInstance();
            $entities = $db->Query(
                "SELECT * FROM " . static::GetTableName() . " WHERE Id = :id",
                [":id" => $id],
                static::class);
            return $entities ? $entities[0] : null;
        }

        public function Save() {
            $mappedProperties = $this->MapPropertiesToDbFormat();
            if ($this->id !== null) {
                $this->Update($mappedProperties);
            }
            else {
                $this->Insert($mappedProperties);
            }
        }

        abstract protected static function GetTableName() : string;
    }
?>