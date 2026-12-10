<?php
class Auth
{
    private PDO $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function getByEmail(string $email): array | false
    {
        $sql = "SELECT id, email, password, role FROM users WHERE email = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$email]);

        return $stmt->fetch();
    }

    public function signup(string $email, string $password): bool
    {
        $sql = "INSERT INTO users (email, password, role) VALUES (?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $email,
            password_hash($password, PASSWORD_DEFAULT),
            "Employee",
        ]);
    }

    public function login(string $email, string $password): array | false
    {
        $sql = "SELECT id, email, password, role FROM users WHERE email = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$email]);

        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password"])) {
            return $user;
        }

        return false;
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
    }

}
