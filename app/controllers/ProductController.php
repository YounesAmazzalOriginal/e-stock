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

    public function create(): bool
    {
        return $this->product->create();
    }
    public function update(int $id): bool
    {
        return $this->product->update($id);
    }
    public function delete(int $id): bool
    {
        return $this->product->delete($id);
    }
}
