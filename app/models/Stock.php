<?php
class Stock
{
    private PDO $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function getAll(): array
    {
        $sql  = "SELECT * FROM products ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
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

    public function removeQuantity(int $productId, int $quantity): bool
    {
        if ($quantity < 1) {
            return false;
        }
        $sql  = "UPDATE products SET quantity = quantity - ? WHERE id = ? AND quantity >= ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$quantity, $productId, $quantity]);
    }

    public function updateQuantity(int $productId, int $quantity): bool
    {
        if ($quantity < 0) {
            return false;
        }
        $sql  = "UPDATE products SET quantity = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$quantity, $productId]);
    }

    public function getTotalQuantity(int $productId): int
    {
        $sql  = "SELECT quantity FROM products WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        return (int) $product["quantity"];
    }

    public function getFilteredProducts(string $name, string $category, string $sort): array
    {
        $sql    = "SELECT * FROM products WHERE 1=1";
        $params = [];

        if ($name !== "") {
            $sql      .= " AND name LIKE ?";
            $params[]  = "%$name%";
        }

        if ($category !== "") {
            $sql      .= " AND category = ?";
            $params[]  = $category;
        }

        if ($sort === "price_asc") {
            $sql .= " ORDER BY price ASC";
        } elseif ($sort === "price_desc") {
            $sql .= " ORDER BY price DESC";
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}
