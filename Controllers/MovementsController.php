<?php
namespace Controllers;

use Models\Movement;
use Models\Product;

require_once __DIR__ . "/ControllerBase.php";

class MovementsController extends ControllerBase {

    public function GetAll() {
        $movements = Movement::GetAll();
        parent::View("Movements/List", ["movements" => $movements], "История движений");
    }

    public function Add(int $productId) {
        $product = Product::GetById($productId);
        if ($product === null) {
            echo "<h1>Товар не найден</h1>";
            return;
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $movement = new Movement();
            $movement->SetProductId($productId);
            $movement->SetType($_POST["type"]);
            $movement->SetQuantity((int)$_POST["quantity"]);
            $movement->SetNotes($_POST["notes"] ?? '');
            $movement->Save();

            $this->updateProductQuantity($productId, $_POST["type"], (int)$_POST["quantity"]);

            header("Location: http://localhost/Kursach/movements");
            exit();
        }

        parent::View("Movements/Add", [
            "product" => $product
        ], "Новое движение — " . $product->GetName());
    }

    private function updateProductQuantity(int $productId, string $type, int $quantity) {
        $product = Product::GetById($productId);
        if ($product) {
            $currentQty = $product->GetQuantity();
            $newQty = ($type === 'in') ? $currentQty + $quantity : $currentQty - $quantity;
            
            if ($newQty < 0) $newQty = 0;

            $product->SetQuantity($newQty);
            $product->Save();
        }
    }
}