<?php
    include "task1.php";
    include "task2.php";
    include "task3.php";
    include "task4.php";

    $humans = [new RussianHuman("Иван"), new EnglishHuman("Alex")];
    
    foreach ($humans as $human) 
    {
        echo($human->introduceYourself() . "<br>");
    }

    $cat = new Cat("Мурка", "белый", 10.2);
    echo($cat->sayHello() . "<br>");

    $lesson = new PaidLesson(
        "Урок о наследовании в PHP", 
        "Лол, кек, чебурек", 
        99.90, 
        "Ложитесь спать, утро вечера мудренее");
    echo(var_dump($lesson) . "<br>");

    $objects = [new Square(5), new Rectangle(2, 4), new Circle(5)];

    foreach ($objects as $object) 
    {
        if ($object instanceof CalculateSquare) 
        {
            echo "Объект класса " . get_class($object) . " реализует интерфейс CalculateSquare. Площадь: " . $object->calculateSquare();
            echo "<br>";
        }
        else 
        {
            echo "Объект класса " . get_class($object) . " не реализует интерфейс CalculateSquare. Площадь: " . $object->calculateSquare();
            echo "<br>";
        }
    }
?>