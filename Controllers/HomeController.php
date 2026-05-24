<?php
    namespace Controllers;

    require_once __DIR__ . "\\ControllerBase.php";

    class HomeController extends ControllerBase {
        
        public function Bye(string $name) {
            parent::View("ByeView", ["name" => $name]);
        }
    }
?>