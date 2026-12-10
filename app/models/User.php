<?php
class User
{
    private PDO $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function getAll(): array
    {
        $sql  = "SELECT id, email, role FROM users ORDER BY FIELD(role, 'Admin','Manager','Employee')";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function getUsersByRole(string $role): array
    {
        $sql  = "SELECT id, email, role FROM users WHERE role = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$role]);
        return $stmt->fetchAll();
    }

    public function getById(int $id): array | false
    {
        $sql  = "SELECT id, email, role FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(string $email, string $password, string $role): bool
    {
        $sql  = "INSERT INTO users (email, password, role) VALUES (?,?,?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$email, password_hash($password, PASSWORD_DEFAULT), $role]);
    }
    public function update(string $email, string $password, string $role, int $id): bool
    {
        $sql  = "UPDATE users SET email=?, password=?, role=? WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$email, password_hash($password, PASSWORD_DEFAULT), $role, $id]);
    }
    public function delete(int $id): bool
    {
        $sql  = "DELETE FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }
}
