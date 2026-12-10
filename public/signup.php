
<?php
    session_start();
    $page_title = "Signup";

    require_once "../config/database.php";

    require_once "../app/models/Auth.php";
    require_once "../app/models/Product.php";
    require_once "../app/models/Stock.php";
    require_once "../app/models/User.php";

    require_once "../app/controllers/AuthController.php";
    require_once "../app/controllers/ProductController.php";
    require_once "../app/controllers/StockController.php";
    require_once "../app/controllers/UserController.php";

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
    $authController    = new AuthController($conn);
    $productController = new ProductController($conn);
    $stockController   = new StockController($conn);
    $userController    = new UserController($conn);

    //

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($authController->signup($email, $password)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Signup failed. This email may already be registered.";
    }
    }
?>

<script>
    let category_stats = <?php echo json_encode($productController->getCategoryStats()); ?>;
</script>

<!DOCTYPE html>
<html lang="fr">
<head>
    <?php require_once "../includes/head.php"; ?>
    <script defer src="assets/js/dashboard.js"></script>
</head>
<body class="bg-background text-text">
    <?php include_once "../includes/nav.php"; ?>

    <form action="" method="post"
        class="w-full max-w-md mx-auto mt-10 bg-surface border border-border rounded-2xl p-8 flex flex-col gap-5 shadow-xl">

        <div class="flex flex-col gap-2 mb-3">
            <h1 class="text-2xl font-bold text-text">Welcome back</h1>
            <p class="text-muted text-sm">Login to your E-Stock Pro account.</p>
        </div>

        <div class="flex flex-col gap-2">
            <label for="email" class="text-sm font-medium text-text">Email address</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="example@email.com"
                class="w-full bg-background border border-border rounded-lg px-4 py-3 text-text text-sm outline-none transition-all placeholder:text-muted/50 user-invalid:border-danger user-valid:border-success focus:border-primary focus:ring-2 focus:ring-primary/20"
                required
            />
        </div>

        <div class="flex flex-col gap-2">
            <label for="password" class="text-sm font-medium text-text">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                class="w-full bg-background border border-border rounded-lg px-4 py-3 text-text text-sm outline-none transition-all placeholder:text-muted/50 user-invalid:border-danger user-valid:border-success focus:border-primary focus:ring-2 focus:ring-primary/20"
                required
            />
        </div>

        <div class="flex flex-col gap-2">
            <label for="role" class="text-sm font-medium text-text">Role (Employee)</label>
        </div>

        <button
            type="submit"
            class="w-full bg-primary text-white font-semibold text-sm py-3 rounded-lg hover:opacity-90 active:scale-[0.98] transition-all mt-2">
            Signup
        </button>

        <p class="text-center text-xs text-muted">
            E-Stock Pro · Inventory Management System
        </p>
    </form>


</body>
</html>