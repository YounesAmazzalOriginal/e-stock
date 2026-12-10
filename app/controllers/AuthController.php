<?php
class AuthController
{
    private Auth $user;

    public function __construct(PDO $conn)
    {
        $this->user = new Auth($conn);
    }

    public function getByEmail(string $email): array | false
    {
        return $this->user->getByEmail($email);
    }

    public function signup(string $email, string $password): bool
    {
        $success = $this->user->signup($email, $password);

        if ($success) {
            $user = $this->user->getByEmail($email);

            if ($user) {
                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["email"]   = $user["email"];
                $_SESSION["role"]    = $user["role"];
            }

        }

        return $success;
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
