<?php
class AuthController
{
    private Auth $user;

    public function __construct(PDO $conn)
    {
        $this->user = new Auth($conn);
    }

    public function signup(string $email, string $password): bool
    {
        return $this->user->signup($email, $password);
    }
    public function login(string $email, string $password): bool
    {
        $user = $this->user->login($email, $password);

        if (! $user) {
            return false;
        }

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["email"]   = $user["email"];
        $_SESSION["role"]    = $user["role"];

        return true;
    }
    public function logout(): void
    {
        $this->user->logout();
    }
}
