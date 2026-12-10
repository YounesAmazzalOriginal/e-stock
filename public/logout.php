<?php
session_start();

$page_title = "Logout";

require_once "../config/database.php";
require_once "../app/models/Auth.php";
require_once "../app/controllers/AuthController.php";

// Database connection
$database = new Database(
    "localhost",
    "root",
    "",
    3306,
    "stock_db",
    "utf8mb4"
);

$conn = $database->getConnection();

$authController = new AuthController($conn);

$authController->logout();

header("Location: index.php");
exit;
