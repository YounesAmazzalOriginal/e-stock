<?php
class StockController
{
    private Stock $stock;

    public function __construct(PDO $conn)
    {
        $this->stock = new Stock($conn);
    }

    public function index(): array
    {
        return $this->stock->getAll();
    }
    public function getByProductId(int $productId): array | false
    {
        return $this->stock->getByProductId($productId);
    }
    public function addQuantity(int $productId, int $quantity): bool
    {
        return $this->stock->addQuantity($productId, $quantity);
    }
    public function removeQuantity(int $productId, int $quantity): bool
    {
        return $this->stock->removeQuantity($productId, $quantity);
    }
    public function updateQuantity(int $productId, int $quantity): bool
    {
        return $this->stock->updateQuantity($productId, $quantity);
    }
    public function getTotalQuantity(int $productId): int | false
    {
        return $this->stock->getTotalQuantity($productId);
    }
    public function getFilteredProducts(string $name, string $category, string $sort): array
    {
        return $this->stock->getFilteredProducts($name, $category, $sort);
    }

}
