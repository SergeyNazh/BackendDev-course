<?php
namespace Models;

class Movement extends ActiveRecord {
    protected $productId;
    protected $type;
    protected $quantity;
    protected $notes;
    protected $createdAt;
    protected $product = null;

    public function GetProductId(): int { 
        return (int)$this->productId; 
    }

    public function SetProductId(int $id) { 
        $this->productId = $id; 
    }

    public function GetType(): string { 
        return $this->type; 
    }

    public function SetType(string $type) { 
        $this->type = $type; 
    }

    public function GetQuantity(): int { 
        return (int)$this->quantity; 
    }

    public function SetQuantity(int $qty) { 
        $this->quantity = $qty; 
    }

    public function GetNotes(): string { 
        return $this->notes ?? "";
    }

    public function SetNotes(string $notes) { 
        $this->notes = $notes; 
    }

    public function GetCreatedAt(): string { 
        return $this->createdAt ?? ""; 
    }

    public function GetProduct(): Product {
        if ($this->product === null) {
            $this->product = Product::GetById($this->productId);
        }
        return $this->product;
    }

    protected static function GetTableName(): string {
        return "Movements";
    }
}