
<?php
    class Product
    {
    private PDO $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function getAll(): array
    {
        $sql  = "SELECT * FROM products";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $products = $stmt->fetchAll();
        return $products;
    }

    public function getById(int $id): array | false
    {
        $sql  = "SELECT * FROM products WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(
        string $name,
        string $category,
        float $price,
        int $quantity
    ): bool {
        $sql  = "INSERT INTO products (name, category, price, quantity) VALUES (?,?,?,?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$name, $category, $price, $quantity]);
    }

    public function delete(int $id): bool
    {
        $sql  = "DELETE FROM products WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function update(
        int $id,
        string $name,
        string $category,
        float $price,
        int $quantity
    ): bool {
        $sql = "UPDATE products
        SET name = ?, category = ?,
        price = ?, quantity = ?
        WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $name,
            $category,
            $price,
            $quantity,
            $id,
        ]);
    }

    public function getCategoryStats(): array
    {
        $sql  = "SELECT category,SUM(quantity) AS total_quantity FROM products GROUP BY category";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
