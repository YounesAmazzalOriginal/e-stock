<?php
    session_start();
    $page_title = "Edit User";

    require_once "../config/database.php";

    require_once "../app/models/Auth.php";
    require_once "../app/models/Product.php";
    require_once "../app/models/Stock.php";
    require_once "../app/models/User.php";

    require_once "../app/controllers/AuthController.php";
    require_once "../app/controllers/ProductController.php";
    require_once "../app/controllers/StockController.php";
    require_once "../app/controllers/UserController.php";

    require_once "../app/helpers/Permission.php";
    Permission::load();
    if (!Permission::can("manage_users")) {
        header("Location: index.php");
        exit;
    }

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

    // Controllers
    // $authController    = new AuthController($conn);
    // $productController = new ProductController($conn);
    // $stockController   = new StockController($conn);
    $userController = new UserController($conn);

    //

    $user = null;
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["user_id"])) {
    $user_id = (int) $_POST["user_id"];

    if (isset($_POST["update"])) {

        $email    = $_POST["email"] ?? "";
        $password = $_POST["password"] ?? "";
        $role     = $_POST["role"] ?? "";

        $userController->update($email, $password, $role, $user_id);

        header("Location: users.php");
        exit;

    } else {
        $user = $userController->show($user_id);
    }
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <?php require_once "../includes/head.php"; ?>
</head>
<body class="bg-background text-text">
    <?php include_once "../includes/nav.php"; ?>

    <form action="" method="post" class="w-full max-w-lg mx-auto mt-10 bg-surface p-8 rounded-xl border border-border flex flex-col gap-6">
        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
        <div>
            <h2 class="text-xl font-semibold">Edit User</h2>
            <p class="text-sm text-muted mt-1">Update user information and permissions.</p>
        </div>
        <div class="flex flex-col gap-2">
            <label class="text-sm font-medium">Email</label>
            <input type="email" name="email" placeholder="Enter email"
                value="<?php echo htmlspecialchars($user['email']); ?>"
                class="bg-background border border-border rounded-lg px-4 py-3 text-sm outline-none focus:border-primary transition-colors">
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-sm font-medium">New Password</label>
            <input type="password" name="password" placeholder="Enter new password"
                class="bg-background border border-border rounded-lg px-4 py-3 text-sm outline-none focus:border-primary transition-colors">
            <span class="text-xs text-muted">Leave empty to keep the current password.</span>
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-sm font-medium">Role</label>
            <select name="role"
                class="bg-background border border-border rounded-lg px-4 py-3 text-sm outline-none focus:border-primary transition-colors">
                <option value="">Select a role</option>
                <option value="Admin">Admin</option>
                <option value="Manager">Manager</option>
                <option value="Employee">Employee</option>
            </select>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-border">
            <a href="users.php"
                class="px-5 py-2.5 rounded-lg border border-border text-sm text-muted hover:bg-background transition-colors">
                Cancel
            </a>

            <button type="submit" name="update"
                class="px-5 py-2.5 rounded-lg bg-primary text-white text-sm font-medium hover:opacity-90 transition-opacity">
                Update User
            </button>
        </div>

    </form>

</body>
</html>