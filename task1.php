<?php
    class Cat
    {
        private $name;
        private $color;
        private $weight;

        public function __construct(string $name, string $color, float $weight)
        {
            $this->name = $name;
            $this->color = $color;
            $this->weight = $weight;
        }

        public function sayHello()
        {
            echo 'Привет! Меня зовут ' . $this->name . '. Я цвета ' . $this->color;
        }

        public function setName(string $name)
        {
            $this->name = $name;
        }

        public function getName(): string
        {
            return $this->name;
        }

        public function getColor():string
        {
            return $this->color;
        }

        public function setColor(string $color)
        {
            $this->color = $color;
        }
    }
?>