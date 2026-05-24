<?php
namespace Controllers;

abstract class ControllerBase {
    
    public function View(string $viewName, array $args = [], string $title = "Складской учёт") {
        extract($args);
        include __DIR__ . '/../Views/' . $viewName . '.php';
    }
}