<?php
    namespace Controllers;
    
    abstract class ControllerBase {
        
        public function View($viewName, array $args = []) {
            extract($args);
            include __DIR__ . "\\..\\Views\\" . $viewName . ".php";
        }
    }
?>