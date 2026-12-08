<?php
class Stock
{
    private PDO $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function getAll(): bool
    {
        $sql  = "SELECT * FROM products";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute();
    }
    public function getByProductId(int $productId): array | false
    {
        $sql  = "SELECT FROM products WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$productId]);
    }
    public function addQuantity(int $productId, int $quantity): bool
    {
        if ($quantity < 1) {
            return false;
        }
        $sql  = "UPDATE products SET quantity = quantity + ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$quantity, $productId]);
    }

    public function 
}
