<?php
class ProductController
{
    private Product $product;

    public function __construct(PDO $conn)
    {
        $this->product = new Product($conn);
    }

    public function index(): array
    {
        return $this->product->getAll();
    }

    public function show(int $id): array | false
    {
        return $this->product->getById($id);
    }

    public function create(string $name, string $category, float $price, int $quantity): bool
    {
        return $this->product->create($name, $category, $price, $quantity);
    }
    public function update($id, $name, $category, $price, $quantity): bool
    {
        return $this->product->update($id, $name, $category, $price, $quantity);
    }
    public function delete(int $id): bool
    {
        return $this->product->delete($id);
    }
    public function getCategoryStats(): array
    {
        return $this->product->getCategoryStats();
    }
}
