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
        return $this->user->login($email, $password);
    }
    public function logout(): void
    {
        return $this->user->logout();
    }
}
