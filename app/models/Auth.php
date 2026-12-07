<?php
class Auth
{
    private PDO $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function signup(string $email, string $password): bool
    {
        $sql  = "INSERT INTO users (email, password) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([$email, password_hash($password, PASSWORD_DEFAULT)]);
    }

    public function login(string $email, string $password): bool
    {
        $sql = "SELECT email, password FROM users WHERE email = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$email]);

        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password"])) {
            return true;
        }
        return false;
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
    }

}
