<?php

class Permission
{
    private static array $permissions = [];
    // avec static on peur directement appeler less method load() et can() sans creer objet !

    public static function load(): void
    {
        self::$permissions = require __DIR__ . "/../../config/permissions.php";
    }

    public static function can(string $action): bool
    {
        $role = $_SESSION["role"] ?? "";

        return in_array($action, self::$permissions[$role] ?? []);
    }
}
