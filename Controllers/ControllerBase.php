<?php
    namespace Controllers;
    
    abstract class ControllerBase {
        
        public function View(string $viewName, array $args = [], string $title = "Мой блог") {
            extract($args);
            include __DIR__ . "\\..\\Views\\" . $viewName . ".php";
        }
    }
?>