<?php
class Product
{
    private PDO $conn;
    private string $name;
    private string $category;
    private float $price;
    private int $quantity;

    public function __construct(PDO $conn, $name, $category, $price, $quantity)
    {
        $this->conn     = $conn;
        $this->name     = $name;
        $this->category = $category;
        $this->price    = $price;
        $this->quantity = $quantity;
    }

    public function getAll(): array
    {
        $sql  = "SELECT * FROM products";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $products = $stmt->fetchAll();
        return $products;
    }

    public function create(): bool
    {
        $sql  = "INSERT INTO products (name, category, price, quantity) VALUES (?,?,?,?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$this->name, $this->category, $this->price, $this->quantity]);
        return $stmt->execute([$this->name, $this->category, $this->price, $this->quantity]);
    }

    public function delete(int $id): bool
    {
        $sql  = "DELETE FROM products WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->execute([$id]);
    }

    // public function update(int $id): bool
    // {
    //     $sql  = "UPDATE products SET name=".$this->name.", price=".$this->price.", quantity=".$this->quantity." WHERE id = ?";
    //     $stmt = $this->conn->prepare($sql);
    //     $stmt->execute([$id]);
    //     return $stmt->execute([$id]);
    // }
}
