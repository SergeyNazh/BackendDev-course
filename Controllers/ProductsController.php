<?php
namespace Controllers;

use Models\Product;

require_once __DIR__ . "/ControllerBase.php";

class ProductsController extends ControllerBase {

    public function GetAll() {
        $products = Product::GetAll();
        parent::View("Products/List", ["products" => $products], "Товары на складе");
    }

    public function Add() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $product = new Product();
            $product->SetName($_POST["name"]);
            $product->SetQuantity((int)$_POST["quantity"]);
            $product->SetPrice((float)$_POST["price"]);
            $product->Save();

            header("Location: http://localhost/Kursach/products");
            exit();
        }

        parent::View("Products/Add", [], "Добавление товара");
    }

    public function Edit(int $id) {
        $product = Product::GetById($id);
        if ($product === null) {
            echo "<h1>Товар не найден</h1>";
            return;
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $product->SetName($_POST["name"]);
            $product->SetQuantity((int)$_POST["quantity"]);
            $product->SetPrice((float)$_POST["price"]);
            $product->Save();

            header("Location: http://localhost/Kursach/products");
            exit();
        }

        parent::View("Products/Edit", ["product" => $product], "Редактирование товара");
    }

    public function Delete(int $id) {
        $product = Product::GetById($id);
        if ($product !== null) {
            $product->Delete();
        }
        header("Location: http://localhost/Kursach/products");
        exit();
    }
}