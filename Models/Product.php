<?php
namespace Models;

class Product extends ActiveRecord {
    protected $name;
    protected $quantity;
    protected $price;
    protected $createdAt;

    public function GetName(): string { 
        return $this->name ?? ""; 
    
        }
    public function SetName(string $name) { 
        $this->name = $name; 
    }

    public function GetQuantity(): int { 
        return (int)($this->quantity ?? 0); 
    }

    public function SetQuantity(int $quantity) { 
        $this->quantity = $quantity; 
    }

    public function GetPrice(): float { 
        return (float)($this->price ?? 0); 
    }

    public function SetPrice(float $price) { 
        $this->price = $price; 
    }

    public function GetCreatedAt(): string { 
        return $this->createdAt ?? ""; 
    }

    protected static function GetTableName(): string {
        return "Products";
    }
}