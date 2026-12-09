<?php
class UserController
{
    private User $user;

    public function __construct(PDO $conn)
    {
        $this->user = new User($conn);
    }

    public function index(): array
    {
        return $this->user->getAll();
    }
    public function getUsersByRole(string $role): array
    {
        return $this->user->getUsersByRole($role);
    }
    public function show(int $id): array | false
    {
        return $this->user->getById($id);
    }
    public function create(string $email, string $password, string $role): bool
    {
        return $this->user->create($email, $password, $role);
    }
    public function update(string $email, string $password, string $role, int $id): bool
    {
        return $this->user->update($email, $password, $role, $id);
    }
    public function delete(int $id): bool
    {
        return $this->user->delete($id);
    }
}
